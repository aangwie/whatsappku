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
import https from 'https';
import { URL } from 'url';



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
/**
 * Robust message text extraction
 */
function getMessageText(msg) {
    if (!msg.message) return '';
    const m = msg.message;

    // Deep jump for wrapped messages
    const body = m.ephemeralMessage?.message ||
        m.viewOnceMessage?.message ||
        m.viewOnceMessageV2?.message ||
        m.documentWithCaptionMessage?.message ||
        m;

    return body.conversation ||
        body.extendedTextMessage?.text ||
        body.imageMessage?.caption ||
        body.videoMessage?.caption ||
        body.templateButtonReplyMessage?.selectedId ||
        body.buttonsResponseMessage?.selectedButtonId ||
        body.listResponseMessage?.singleSelectReply?.selectedRowId ||
        '';
}

const sessions = new Map();
const qrCodes = new Map();
const deviceLogs = new Map(); // Store last 50 logs per device
const initializingSessions = new Set(); // Prevent duplicate inits
const phoneToDevice = new Map(); // Map phone number to deviceId
const webhooks = new Map(); // Store webhook URLs per device

// Base session directory
const SESSIONS_DIR = path.join(__dirname, '.baileys_auth');
const WEBHOOKS_FILE = path.join(SESSIONS_DIR, 'webhooks.json');
const DEBUG_LOG_FILE = path.join(__dirname, 'gateway_debug.log');

// Ensure sessions directory exists
if (!fs.existsSync(SESSIONS_DIR)) {
    fs.mkdirSync(SESSIONS_DIR, { recursive: true });
}

// File-based logging for cPanel debugging
function fileLog(message) {
    const timestamp = new Date().toISOString();
    const logLine = `[${timestamp}] ${message}\n`;
    try {
        fs.appendFileSync(DEBUG_LOG_FILE, logLine);
    } catch (e) {
        // silent fail
    }
}

// Log startup
fileLog('=== GATEWAY STARTING ===');
fileLog(`Node version: ${process.version}`);
fileLog(`Working directory: ${__dirname}`);

// Load webhooks from file

try {
    if (fs.existsSync(WEBHOOKS_FILE)) {
        fileLog(`Loading webhooks from: ${WEBHOOKS_FILE}`);
        const rawData = fs.readFileSync(WEBHOOKS_FILE, 'utf-8');
        fileLog(`Raw webhooks data: ${rawData.substring(0, 500)}`);
        const data = JSON.parse(rawData);
        Object.entries(data).forEach(([id, meta]) => {
            // Support legacy format (string) and new format (object)
            if (typeof meta === 'string') {
                webhooks.set(id, { url: meta, type: 'url', deepseek_api_key: null, gemini_api_key: null, zepai_api_key: null, chatgpt_api_key: null, app_url: null });
            } else {
                // Ensure all API key fields exist
                meta.deepseek_api_key = meta.deepseek_api_key || null;
                meta.gemini_api_key = meta.gemini_api_key || null;
                meta.zepai_api_key = meta.zepai_api_key || null;
                meta.chatgpt_api_key = meta.chatgpt_api_key || null;
                webhooks.set(id, meta);
            }

            // Log with correct API key based on type
            const getKeyForType = (m) => {
                switch (m.type) {
                    case 'deepseek': return m.deepseek_api_key;
                    case 'gemini': return m.gemini_api_key;
                    case 'zepai': return m.zepai_api_key;
                    case 'chatgpt': return m.chatgpt_api_key;
                    default: return null;
                }
            };
            fileLog(`Loaded webhook for device ${id}: type=${meta?.type}, hasKey=${!!getKeyForType(meta)}`);
        });
        fileLog(`Total webhooks loaded: ${webhooks.size}`);
        console.log('Loaded webhooks from file:', webhooks.size);
    } else {
        fileLog(`Webhooks file not found: ${WEBHOOKS_FILE}`);
    }
} catch (err) {
    fileLog(`Failed to load webhooks: ${err.message}`);
    console.error('Failed to load webhooks:', err);
}


function saveWebhooks() {
    try {
        const data = Object.fromEntries(webhooks);
        fs.writeFileSync(WEBHOOKS_FILE, JSON.stringify(data, null, 2));
    } catch (err) {
        console.error('Failed to save webhooks:', err);
    }
}

/**
 * Generic HTTP/HTTPS Request Helper (Zero Dependency for older Node versions)
 */
function httpRequest(url, options = {}) {
    return new Promise((resolve, reject) => {
        try {
            const parsedUrl = new URL(url);
            const protocol = parsedUrl.protocol === 'https:' ? https : http;

            const reqOptions = {
                hostname: parsedUrl.hostname,
                port: parsedUrl.port || (parsedUrl.protocol === 'https:' ? 443 : 80),
                path: parsedUrl.pathname + parsedUrl.search,
                method: options.method || 'GET',
                headers: options.headers || {},
                timeout: options.timeout || 60000
            };

            const req = protocol.request(reqOptions, (res) => {
                let data = '';
                res.on('data', (chunk) => data += chunk);
                res.on('end', () => {
                    resolve({
                        ok: res.statusCode >= 200 && res.statusCode < 300,
                        status: res.statusCode,
                        statusText: res.statusMessage,
                        json: async () => JSON.parse(data),
                        text: async () => data
                    });
                });
            });

            req.on('error', (err) => reject(err));
            req.on('timeout', () => {
                req.destroy();
                reject(new Error('Request Timeout'));
            });

            if (options.body) {
                if (typeof options.body === 'object') {
                    req.write(JSON.stringify(options.body));
                } else {
                    req.write(options.body);
                }
            }
            req.end();
        } catch (err) {
            reject(err);
        }
    });
}

/**
 * Trigger webhook for a device
 */
async function triggerWebhook(deviceId, type, data) {
    const meta = webhooks.get(String(deviceId));
    if (!meta || meta.type !== 'url' || !meta.url) return;

    const url = meta.url;

    try {
        console.log(`[Device ${deviceId}] Triggering webhook (${type}): ${url}`);

        // Simplified Payload
        let payload = {
            device_id: deviceId,
            type: type,
            timestamp: new Date().toISOString()
        };

        if (type === 'message') {
            // Text-only payload as requested
            payload.data = {
                from: data.key.remoteJid,
                message: data.message?.conversation ||
                    data.message?.extendedTextMessage?.text ||
                    "[Non-text message skipped]"
            };
        } else {
            payload.data = data;
        }

        const response = await httpRequest(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: payload
        });

        if (!response.ok) {
            console.error(`[Device ${deviceId}] Webhook failed with status ${response.status}`);
            addLog(deviceId, `Webhook failed: ${response.status}`);
        } else {
            addLog(deviceId, `Webhook delivered successfully (${type})`);
        }
    } catch (err) {
        console.error(`[Device ${deviceId}] Webhook error:`, err.message);
        addLog(deviceId, `Webhook error: ${err.message}`);
    }
}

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
    sendToAppLog(deviceId, message);
}

/**
 * Send log to Laravel database
 */
async function sendToAppLog(deviceId, message, type = 'info') {
    const meta = webhooks.get(String(deviceId));
    if (meta && meta.app_url) {
        try {
            // Avoid infinite loops if logging the log call
            if (message.includes('/device/log')) return;

            const url = `${meta.app_url.replace(/\/$/, '')}/api/device/log`;
            httpRequest(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: {
                    device_id: deviceId,
                    message: message,
                    type: type
                }
            }).catch(() => { }); // Fire and forget to avoid slowing down socket
        } catch (e) {
            // Silently fail to avoid loops
        }
    } else {
        // No log, but we could warn once
        // console.warn(`[Device ${deviceId}] Missing app_url for logging.`);
    }
}

import dns from 'dns';
function checkDNS() {
    return new Promise((resolve) => {
        dns.lookup('web.whatsapp.com', (err) => {
            resolve(!err);
        });
    });
}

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

            // Trigger webhook for status change
            if (connection) {
                triggerWebhook(deviceId, 'connection_update', {
                    status: connection,
                    qr: !!qr
                });
            }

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

        // Listen for incoming messages
        sock.ev.on('messages.upsert', async (m) => {
            if (m.type === 'notify') {
                for (const msg of m.messages) {
                    if (!msg.key.fromMe) {
                        const messageText = getMessageText(msg);
                        const remoteJid = msg.key.remoteJid;

                        fileLog(`[Device ${deviceId}] Message from ${remoteJid}: "${messageText}"`);
                        console.log(`[Device ${deviceId}] Incoming from ${remoteJid}: ${messageText || '[Empty/Media]'}`);

                        const meta = webhooks.get(String(deviceId));

                        // Runtime fallback: Treat 'gemini' as 'deepseek' for legacy configs
                        const aiProviders = ['deepseek', 'gemini', 'zepai', 'chatgpt'];
                        const isAiProvider = meta && aiProviders.includes(meta.type);

                        // Get the correct API key based on provider type
                        const getApiKeyForProvider = (m) => {
                            if (!m) return null;
                            switch (m.type) {
                                case 'deepseek': return m.deepseek_api_key;
                                case 'gemini': return m.gemini_api_key;
                                case 'zepai': return m.zepai_api_key;
                                case 'chatgpt': return m.chatgpt_api_key;
                                default: return null;
                            }
                        };
                        const apiKey = getApiKeyForProvider(meta);

                        addLog(deviceId, `Incoming Msg from ${remoteJid}. Type: ${meta?.type || 'none'}, Key: ${!!apiKey}`);

                        if (isAiProvider) {
                            if (apiKey && messageText) {
                                fileLog(`[Device ${deviceId}] Triggering Deepseek relay for ${remoteJid}`);
                                addLog(deviceId, `Auto-Reply triggered (${meta.type}) for ${remoteJid}`);
                                handleAiReply(deviceId, sock, remoteJid, messageText, apiKey, meta.type)
                                    .then(() => {
                                        addLog(deviceId, `Reply sent successfully to ${remoteJid}`);
                                    })
                                    .catch(err => {
                                        fileLog(`[Device ${deviceId}] Deepseek error: ${err.message}`);
                                        addLog(deviceId, `Reply failed: ${err.message}`);
                                    });
                            } else {
                                if (!apiKey) {
                                    fileLog(`[Device ${deviceId}] Error: API Key missing in config`);
                                    addLog(deviceId, "Auto-Reply failed: API Key missing");
                                }
                                if (!messageText) {
                                    fileLog(`[Device ${deviceId}] Skipping: Empty message text`);
                                    addLog(deviceId, `Auto-Reply skipped: Empty message text`);
                                }
                            }
                        } else {
                            fileLog(`[Device ${deviceId}] Triggering standard URL webhook for ${remoteJid}`);
                            addLog(deviceId, `Triggering standard URL webhook`);
                            triggerWebhook(deviceId, 'message', msg);
                        }
                    }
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

/**
 * Set Webhook metadata for a device
 */
app.post('/set-webhook', (req, res) => {
    const { device_id, webhook_url, webhook_type, deepseek_api_key, gemini_api_key, zepai_api_key, chatgpt_api_key, app_url } = req.body;

    if (!device_id) {
        return res.status(400).json({ error: 'Missing device_id' });
    }

    const type = webhook_type || 'url';

    if (type === 'none') {
        webhooks.delete(String(device_id));
    } else {
        webhooks.set(String(device_id), {
            url: webhook_url || null,
            type: type,
            deepseek_api_key: deepseek_api_key || null,
            gemini_api_key: gemini_api_key || null,
            zepai_api_key: zepai_api_key || null,
            chatgpt_api_key: chatgpt_api_key || null,
            app_url: app_url || null
        });
    }

    saveWebhooks();
    console.log(`[Device ${device_id}] Webhook updated: Type=${type}`);

    // Check if the selected provider has an API key
    const hasKey = type === 'deepseek' ? !!deepseek_api_key :
        type === 'gemini' ? !!gemini_api_key :
            type === 'zepai' ? !!zepai_api_key :
                type === 'chatgpt' ? !!chatgpt_api_key : false;
    addLog(device_id, `Configuration updated: Type=${type}, Has Key=${hasKey}`);

    res.json({ success: true, message: 'Webhook updated successfully' });
});

async function handleAiReply(deviceId, sock, remoteJid, text, apiKey, providerType) {
    const meta = webhooks.get(String(deviceId));
    const appUrl = meta?.app_url;

    try {
        fileLog(`[Device ${deviceId}] Starting ${providerType} reply for ${remoteJid}`);
        addLog(deviceId, `Generating ${providerType} reply for ${remoteJid}...`);

        let replyText = null;

        // Use PHP proxy for all AI providers
        if (appUrl) {
            try {
                const proxyUrl = `${appUrl.replace(/\/$/, '')}/api/ai/generate`;
                fileLog(`[Device ${deviceId}] Using PHP proxy: ${proxyUrl}`);
                addLog(deviceId, `Calling ${providerType} via PHP proxy...`);

                const proxyResponse = await httpRequest(proxyUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: {
                        api_key: apiKey,
                        prompt: text,
                        provider: providerType
                    }
                });

                if (proxyResponse.ok) {
                    const proxyResult = await proxyResponse.json();
                    if (proxyResult.success && proxyResult.reply) {
                        replyText = proxyResult.reply;
                        addLog(deviceId, `${providerType} proxy success!`);
                    } else {
                        throw new Error(proxyResult.error || `${providerType} proxy returned empty response`);
                    }
                } else {
                    const proxyErr = await proxyResponse.json().catch(() => ({}));
                    throw new Error(proxyErr.error || `${providerType} proxy returned status ${proxyResponse.status}`);
                }
            } catch (proxyErr) {
                addLog(deviceId, `${providerType} proxy failed: ${proxyErr.message}`);
                throw proxyErr;
            }
        } else {
            throw new Error("No app_url configured. AI providers require PHP proxy.");
        }

        if (replyText) {
            if (sock) {
                await sock.sendMessage(remoteJid, { text: replyText });
                addLog(deviceId, `Sent ${providerType} reply to ${remoteJid}`);
            } else {
                addLog(deviceId, `${providerType} reply generated (Test Mode): ${replyText}`);
            }
            return replyText;
        } else {
            throw new Error('No reply text generated');
        }
    } catch (err) {
        console.error(`[${providerType}] Error:`, err.message);
        addLog(deviceId, `${providerType} Error: ${err.message}`);
        throw err;
    }
}

// Legacy function for backwards compatibility
async function handleDeepseekReply(deviceId, sock, remoteJid, text, apiKey) {
    return handleAiReply(deviceId, sock, remoteJid, text, apiKey, 'deepseek');
}


/**
 * Test Webhook for a device
 */
app.post('/test-webhook', async (req, res) => {
    const { device_id, webhook_url, webhook_type, deepseek_api_key, gemini_api_key, zepai_api_key, chatgpt_api_key, app_url } = req.body;
    const meta = webhooks.get(String(device_id)) || {};
    const type = webhook_type || meta.type || 'url';
    const url = webhook_url || meta.url;

    // Get the correct API key based on provider type
    const getApiKey = () => {
        switch (type) {
            case 'deepseek': return deepseek_api_key || meta.deepseek_api_key;
            case 'gemini': return gemini_api_key || meta.gemini_api_key;
            case 'zepai': return zepai_api_key || meta.zepai_api_key;
            case 'chatgpt': return chatgpt_api_key || meta.chatgpt_api_key;
            default: return null;
        }
    };
    const apiKey = getApiKey();

    const aiProviders = ['deepseek', 'gemini', 'zepai', 'chatgpt'];

    if (aiProviders.includes(type)) {
        if (!apiKey) return res.status(400).json({ error: `${type.charAt(0).toUpperCase() + type.slice(1)} API Key is required` });
        try {
            const reply = await handleAiReply(device_id || 'test', null, 'test@s.whatsapp.net', 'Hello, this is a test message', apiKey, type);
            return res.json({
                success: true,
                message: `${type.charAt(0).toUpperCase() + type.slice(1)} test success!`,
                data: { reply: reply }
            });
        } catch (err) {
            return res.status(500).json({
                success: false,
                error: `${type.charAt(0).toUpperCase() + type.slice(1)} test failed: ` + err.message
            });
        }
    }

    if (!url) {
        return res.status(400).json({ error: 'No webhook URL configured or provided' });
    }

    try {
        console.log(`[Device ${device_id || 'Test'}] Testing webhook: ${url}`);
        const samplePayload = {
            device_id: device_id || 'test_device',
            type: 'test',
            data: {
                message: 'This is a test notification from WhatsApp Gateway',
                status: 'success'
            },
            timestamp: new Date().toISOString()
        };

        const response = await httpRequest(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: samplePayload
        });

        if (response.ok) {
            res.json({ success: true, message: 'Test webhook delivered successfully' });
        } else {
            res.status(response.status).json({
                error: `Webhook returned status ${response.status}`,
                details: await response.text().catch(() => 'No details')
            });
        }
    } catch (err) {
        res.status(500).json({ error: 'Failed to deliver test webhook: ' + err.message });
    }
});

// Start
server.listen(PORT, () => {
    console.log(`WhatsApp Gateway running on port ${PORT}`);
});
