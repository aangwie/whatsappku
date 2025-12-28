import express from 'express';
import cors from 'cors';
import {
    makeWASocket,
    useMultiFileAuthState,
    DisconnectReason,
    Browsers,
    delay,
    fetchLatestBaileysVersion
} from '@whiskeysockets/baileys';
import pino from 'pino';
import qrcode from 'qrcode';
import path from 'path';
import fs from 'fs';
import { fileURLToPath } from 'url';
import { Server } from 'socket.io';
import http from 'http';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const server = http.createServer(app);
const io = new Server(server, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    }
});
const PORT = process.env.PORT || 3123;

app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Store active socket connections and QR codes
const sessions = new Map();
const qrCodes = new Map();
const deviceLogs = new Map(); // Store last 50 logs per device
const initializingSessions = new Set(); // Prevent duplicate inits
const phoneToDevice = new Map(); // Map phone number to deviceId

function addLog(deviceId, message) {
    if (!deviceLogs.has(deviceId)) {
        deviceLogs.set(deviceId, []);
    }
    const logs = deviceLogs.get(deviceId);
    const timestamp = new Date().toLocaleTimeString();
    const formattedLog = `[${timestamp}] ${message}`;
    logs.push(formattedLog);
    if (logs.length > 50) logs.shift(); // Keep last 50

    // Emit via socket
    io.to(`device_${deviceId}`).emit('log', formattedLog);

    console.log(`[Device ${deviceId}] ${message}`);
}

import dns from 'dns';
function checkDNS() {
    return new Promise((resolve) => {
        dns.lookup('web.whatsapp.com', (err) => {
            resolve(!err);
        });
    });
}

// Base session directory
const SESSIONS_DIR = path.join(__dirname, '.baileys_auth');

// Ensure sessions directory exists and is writable
try {
    if (!fs.existsSync(SESSIONS_DIR)) {
        fs.mkdirSync(SESSIONS_DIR, { recursive: true });
        console.log('Created sessions directory:', SESSIONS_DIR);
    }
    // Test write
    const testFile = path.join(SESSIONS_DIR, 'test.txt');
    fs.writeFileSync(testFile, 'test');
    fs.unlinkSync(testFile);
} catch (err) {
    console.error('CRITICAL: Sessions directory is not writable:', err);
}

/**
 * Initialize or retrieve a WhatsApp session
 */
async function getOrCreateSession(deviceId) {
    if (sessions.has(deviceId)) {
        return sessions.get(deviceId);
    }

    if (initializingSessions.has(deviceId)) {
        addLog(deviceId, "Session already initializing, skipping duplicate call.");
        return null;
    }

    initializingSessions.add(deviceId);

    try {
        const sessionDir = path.join(SESSIONS_DIR, `device_${deviceId}`);
        const { state, saveCreds } = await useMultiFileAuthState(sessionDir);

        // Fetch version with timeout fallback
        let version = [2, 3000, 1015901307]; // Fallback safe version
        try {
            const { version: latestVersion } = await Promise.race([
                fetchLatestBaileysVersion(),
                new Promise((_, reject) => setTimeout(() => reject(new Error('Timeout')), 5000))
            ]);
            version = latestVersion;
            addLog(deviceId, `Using fetched Baileys version: ${version.join('.')}`);
        } catch (e) {
            addLog(deviceId, `Using fallback Baileys version due to fetch timeout/error.`);
        }

        const sock = makeWASocket({
            auth: state,
            version: version,
            printQRInTerminal: false,
            logger: pino({ level: 'info' }),
            browser: Browsers.ubuntu('Chrome'),
            syncFullHistory: false,
            connectTimeoutMs: 30000,
            defaultQueryTimeoutMs: 15000,
            keepAliveIntervalMs: 10000
        });

        sessions.set(deviceId, sock);

        sock.ev.on('creds.update', saveCreds);

        sock.ev.on('connection.update', async (update) => {
            const { connection, lastDisconnect, qr } = update;

            addLog(deviceId, `Connection state: ${connection || 'updating...'}, QR available: ${!!qr}`);

            if (qr) {
                addLog(deviceId, `QR Generated successfully.`);
                try {
                    const qrDataUrl = await qrcode.toDataURL(qr);
                    qrCodes.set(deviceId, qrDataUrl);
                    io.to(`device_${deviceId}`).emit('qr', qrDataUrl);
                } catch (err) {
                    addLog(deviceId, `QR conversion error: ${err.message}`);
                }
            }

            if (connection === 'open') {
                const phoneNumber = sock.user.id.split(':')[0];
                addLog(deviceId, `Connected successfully as ${phoneNumber}!`);
                qrCodes.delete(deviceId);
                initializingSessions.delete(deviceId);
                phoneToDevice.set(phoneNumber, deviceId);
                io.to(`device_${deviceId}`).emit('status', { status: 'connected', phone_number: phoneNumber });
            }

            if (connection === 'close') {
                const statusCode = (lastDisconnect?.error)?.output?.statusCode;
                const shouldReconnect = statusCode !== DisconnectReason.loggedOut && statusCode !== 405;

                addLog(deviceId, `Connection closed. Status: ${statusCode}, Reconnecting: ${shouldReconnect}`);

                if (sessions.get(deviceId) === sock) {
                    sessions.delete(deviceId);
                    qrCodes.delete(deviceId);
                }

                io.to(`device_${deviceId}`).emit('status', { status: 'disconnected', code: statusCode });

                if (statusCode === 405 || statusCode === DisconnectReason.loggedOut) {
                    initializingSessions.delete(deviceId); // Allow re-init after hard failure
                    addLog(deviceId, `Clearing session directory due to status ${statusCode}...`);
                    try {
                        if (fs.existsSync(sessionDir)) {
                            fs.rmSync(sessionDir, { recursive: true, force: true });
                        }
                    } catch (e) {
                        addLog(deviceId, `Failed to delete session directory: ${e.message}`);
                    }
                }

                if (shouldReconnect) {
                    setTimeout(() => {
                        initializingSessions.delete(deviceId);
                        getOrCreateSession(deviceId);
                    }, 5000);
                }
            }
        });

        // Timeout if stuck in connecting for too long
        setTimeout(() => {
            const currentSock = sessions.get(deviceId);
            if (currentSock === sock && !sock.user && !qrCodes.has(deviceId)) {
                addLog(deviceId, 'Connection timeout: Stuck in connecting for >30s. Restarting...');
                sock.end(new Error('Connection timeout'));
                sessions.delete(deviceId);
                initializingSessions.delete(deviceId);
                getOrCreateSession(deviceId);
            }
        }, 30000);

        return sock;

    } catch (e) {
        addLog(deviceId, `Init Error: ${e.message}`);
        initializingSessions.delete(deviceId);
        return null;
    }
}

/**
 * Root endpoint for cPanel health check
 */
app.get('/', (req, res) => {
    res.send('WhatsApp Gateway is running');
});

/**
 * Health check
 */
app.get('/health', async (req, res) => {
    const dnsOk = await checkDNS();
    res.json({
        status: 'ok',
        engine: 'Baileys',
        activeSessions: sessions.size,
        dns: dnsOk ? 'Connected' : 'Failed (Cannot resolve web.whatsapp.com)'
    });
});

/**
 * Get QR Code
 */
app.get('/qr/:deviceId', async (req, res) => {
    const { deviceId } = req.params;
    const { force } = req.query;

    try {
        if (force === 'true') {
            console.log(`[Device ${deviceId}] Force reset requested`);
            const sock = sessions.get(deviceId);
            if (sock) {
                sock.end(undefined);
                sessions.delete(deviceId);
            }
            qrCodes.delete(deviceId);
            // Delete folder
            const sessionDir = path.join(SESSIONS_DIR, `device_${deviceId}`);
            if (fs.existsSync(sessionDir)) {
                fs.rmSync(sessionDir, { recursive: true, force: true });
            }
        }

        // If already connected?
        const sock = sessions.get(deviceId);
        if (sock && sock?.user) {
            return res.json({ status: 'connected', phone_number: sock.user.id.split(':')[0] });
        }

        if (qrCodes.has(deviceId)) {
            return res.json({ status: 'pending', qr: qrCodes.get(deviceId) });
        }

        // Initialize in background if not exists
        if (!sock && !initializingSessions.has(deviceId)) {
            addLog(deviceId, `Starting new session initialization...`);
            getOrCreateSession(deviceId).catch(e => addLog(deviceId, `Background init error: ${e.message}`));
        } else if (initializingSessions.has(deviceId)) {
            addLog(deviceId, `QR request: Session is already in the process of initializing.`);
        } else {
            addLog(deviceId, `QR request for existing session (Status: ${sock.user ? 'Connected' : 'Connecting'})`);
        }

        // Wait a brief moment for QR generation
        res.json({ status: 'initializing', message: 'Generating QR code, please wait...' });

    } catch (error) {
        addLog(deviceId, `QR Endpoint error: ${error.message}`);
        res.status(500).json({ error: error.message });
    }
});

/**
 * Get Logs per Device
 */
app.get('/logs/:deviceId', (req, res) => {
    const { deviceId } = req.params;
    res.json({
        logs: deviceLogs.get(deviceId) || []
    });
});

/**
 * Check Status
 */
app.get('/status/:deviceId', async (req, res) => {
    const { deviceId } = req.params;

    // Check if session exists in memory
    const sock = sessions.get(deviceId);

    if (sock && sock?.user) {
        return res.json({
            status: 'connected',
            phone_number: sock.user.id.split(':')[0]
        });
    }

    // Check if credentials exist on disk but not loaded?
    const sessionDir = path.join(SESSIONS_DIR, `device_${deviceId}`);

    // If we have a QR code, it's pending scan
    if (qrCodes.has(deviceId)) {
        return res.json({ status: 'pending' });
    }

    // Attempt to load session if it exists on disk
    if (fs.existsSync(sessionDir) && !sock) {
        // Trigger load
        getOrCreateSession(deviceId);
        return res.json({ status: 'connecting' });
    }

    res.json({ status: 'disconnected' });
});

/**
 * Send Message
 */
app.post('/send', async (req, res) => {
    const { device_id, sender, recipient, message, nomor_pengirim, nomor_penerima, pesan, api_key } = req.body;

    // Mapping new parameter names
    let finalDeviceId = device_id;
    let finalRecipient = nomor_penerima || recipient;
    let finalMessage = pesan || message;
    let finalSender = nomor_pengirim || sender;

    // If device_id is missing, try to find by sender phone number
    if (!finalDeviceId && finalSender) {
        finalDeviceId = phoneToDevice.get(finalSender.replace(/[^0-9]/g, ''));
    }

    if (!finalDeviceId || !finalRecipient || !finalMessage) {
        return res.status(400).json({ error: 'Missing required fields (nomor_pengirim/device_id, nomor_penerima, pesan)' });
    }

    try {
        let sock = sessions.get(String(finalDeviceId));

        if (!sock) {
            // Try to restore session
            if (fs.existsSync(path.join(SESSIONS_DIR, `device_${finalDeviceId}`))) {
                sock = await getOrCreateSession(String(finalDeviceId));
                // Wait briefly for connection
                await delay(2000);
            } else {
                return res.status(400).json({ error: `Device ${finalDeviceId} not connected or specialized session not found.` });
            }
        }

        // Wait for socket to be open
        // (Baileys automatically queues logic, but we should check simple status)

        let formattedRecipient = finalRecipient.replace(/[^0-9]/g, '');
        if (!formattedRecipient.endsWith('@s.whatsapp.net')) {
            formattedRecipient += '@s.whatsapp.net';
        }

        const sentMsg = await sock.sendMessage(formattedRecipient, { text: finalMessage });

        console.log(`[Device ${finalDeviceId}] Sent to ${formattedRecipient}`);

        res.json({
            success: true,
            messageId: sentMsg.key.id
        });

    } catch (error) {
        console.error(`[Device ${device_id}] Send Error:`, error);
        res.status(500).json({ error: error.message });
    }
});

/**
 * Send Media Message
 */
app.post('/send-media', async (req, res) => {
    const { device_id, sender, recipient, type, url, file_path, caption, message } = req.body;

    let finalDeviceId = device_id;
    let finalRecipient = recipient;
    let finalType = type; // image, video, audio
    let finalUrl = url;
    let finalFilePath = file_path;
    let finalCaption = caption || message || '';

    if (!finalDeviceId || !finalRecipient || !finalType || (!finalUrl && !finalFilePath)) {
        return res.status(400).json({ error: 'Missing required fields (device_id, recipient, type, url/file_path)' });
    }

    try {
        let sock = sessions.get(String(finalDeviceId));

        if (!sock) {
            if (fs.existsSync(path.join(SESSIONS_DIR, `device_${finalDeviceId}`))) {
                sock = await getOrCreateSession(String(finalDeviceId));
                await delay(2000);
            } else {
                return res.status(400).json({ error: `Device ${finalDeviceId} not connected or session not found.` });
            }
        }

        let formattedRecipient = finalRecipient.replace(/[^0-9]/g, '');
        if (!formattedRecipient.endsWith('@s.whatsapp.net') && !formattedRecipient.endsWith('@g.us')) {
            formattedRecipient += '@s.whatsapp.net';
        }

        // Determine source: local file or URL
        let mediaSource = { url: finalUrl };
        if (finalFilePath && fs.existsSync(finalFilePath)) {
            console.log(`[Device ${finalDeviceId}] Using local file path: ${finalFilePath}`);
            mediaSource = fs.readFileSync(finalFilePath);
        } else if (finalUrl) {
            console.log(`[Device ${finalDeviceId}] Using URL: ${finalUrl}`);
        } else {
            return res.status(400).json({ error: 'Local file path not found and no URL provided.' });
        }

        let mediaContent = {};
        if (finalType === 'image') {
            mediaContent = { image: mediaSource, caption: finalCaption };
        } else if (finalType === 'video') {
            mediaContent = { video: mediaSource, caption: finalCaption };
        } else if (finalType === 'audio') {
            mediaContent = { audio: mediaSource, mimetype: 'audio/mp4', ptt: true };
        } else {
            return res.status(400).json({ error: 'Invalid media type. Supported: image, video, audio' });
        }

        const sentMsg = await sock.sendMessage(formattedRecipient, mediaContent);

        console.log(`[Device ${finalDeviceId}] Sent ${finalType} to ${formattedRecipient}`);

        res.json({
            success: true,
            messageId: sentMsg.key.id
        });

    } catch (error) {
        console.error(`[Device ${finalDeviceId}] Send Media Error:`, error);
        res.status(500).json({ error: error.message });
    }
});

/**
 * Disconnect
 */
app.post('/disconnect/:deviceId', async (req, res) => {
    const { deviceId } = req.params;
    const sessionDir = path.join(SESSIONS_DIR, `device_${deviceId}`);

    try {
        const sock = sessions.get(deviceId);
        if (sock) {
            await sock.logout(); // Will clean up creds usually
            sock.end(undefined);
            sessions.delete(deviceId);
        }

        qrCodes.delete(deviceId);

        // Force cleanup directory just in case
        if (fs.existsSync(sessionDir)) {
            fs.rmSync(sessionDir, { recursive: true, force: true });
        }

        res.json({ success: true, message: 'Disconnected' });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
});

// Socket IO Connection Handling
io.on('connection', (socket) => {
    socket.on('join', (deviceId) => {
        socket.join(`device_${deviceId}`);
        console.log(`Socket client joined room: device_${deviceId}`);
    });
});

// Start
server.listen(PORT, () => {
    console.log(`Baileys Gateway with Socket.io running on port ${PORT}`);
});
