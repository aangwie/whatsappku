@extends('layouts.app')

@section('title', 'Hubungkan Perangkat')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.devices.index') }}"
            class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Perangkat
        </a>
        <h1 class="text-3xl font-bold text-white">Hubungkan Perangkat: {{ $device->name }}</h1>
        <p class="text-slate-400 mt-1">Scan QR code dengan aplikasi WhatsApp di HP Anda</p>
    </div>

    <div class="max-w-xl mx-auto">
        <div class="glass rounded-xl p-8 text-center">
            <!-- QR Code Container -->
            <div id="qr-container" class="mb-6">
                <div id="qr-loading" class="py-12">
                    <div
                        class="w-16 h-16 border-4 border-primary-500 border-t-transparent rounded-full animate-spin mx-auto mb-4">
                    </div>
                    <p class="text-slate-400">Membuat QR code...</p>
                </div>
                <div id="qr-code" class="hidden">
                    <div class="bg-white p-4 rounded-xl inline-block mb-4">
                        <img id="qr-image" src="" alt="QR Code" class="w-64 h-64">
                    </div>
                </div>
                <div id="qr-connected" class="hidden py-12">
                    <div class="w-20 h-20 rounded-full bg-primary-500/20 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Terhubung!</h3>
                    <p class="text-slate-400" id="connected-number"></p>
                </div>
                <div id="qr-error" class="hidden py-12">
                    <div class="w-20 h-20 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Error Koneksi</h3>
                    <p class="text-slate-400" id="error-message">Tidak dapat terhubung ke gateway</p>
                    <button onclick="refreshQR()"
                        class="mt-4 px-4 py-2 bg-primary-600 hover:bg-primary-700 rounded-lg text-white transition-colors">
                        Coba Lagi
                    </button>
                </div>
            </div>

            <div id="qr-instructions" class="text-left">
                <h3 class="font-semibold text-white mb-3">Cara menghubungkan:</h3>
                <ol class="space-y-2 text-sm text-slate-400">
                    <li class="flex items-start gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white shrink-0">1</span>
                        <span>Buka WhatsApp di HP Anda</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white shrink-0">2</span>
                        <span>Ketuk Menu (⋮) atau Pengaturan lalu pilih "Perangkat Tertaut"</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white shrink-0">3</span>
                        <span>Ketuk "Tautkan Perangkat"</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white shrink-0">4</span>
                        <span>Arahkan kamera HP Anda ke QR code ini</span>
                    </li>
                </ol>
            </div>
        </div>

        <div class="mt-6 p-4 rounded-lg bg-yellow-500/10 border border-yellow-500/20">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="text-sm text-yellow-300 font-medium">Biarkan halaman ini terbuka</p>
                    <p class="text-sm text-slate-400 mt-1">QR code akan diperbaharui otomatis. Pastikan WhatsApp gateway
                        sudah berjalan.</p>
                </div>
            </div>
        </div>

        <!-- Log Monitoring Panel -->
        <div class="mt-8 glass rounded-xl overflow-hidden">
            <div class="bg-slate-800 px-4 py-2 border-b border-slate-700 flex items-center gap-2">
                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                </div>
                <span class="text-xs font-mono text-slate-400">Node.js Gateway Logs</span>
            </div>
            <div id="log-container"
                class="p-4 bg-slate-900 font-mono text-xs h-48 overflow-y-auto scrollbar-thin scrollbar-thumb-slate-700">
                <div class="text-slate-500 italic">Menunggu log dari gateway...</div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.socket.io/4.7.4/socket.io.min.js"></script>
        <script>
            const deviceId = "{{ $device->id }}";
            let checkInterval;
            let qrInterval;
            let logInterval;
            let retryCount = 0;
            const maxRetries = 15; // 30 seconds (2s interval)

            // Socket.io initialization
            let socket;
            try {
                // Try to connect to the gateway directly if possible
                // Using the dynamic gateway URL from settings or default
                const gatewayUrl = "{{ \App\Models\Setting::getValue('gateway_url', 'http://localhost:3123') }}";
                socket = io(gatewayUrl);

                socket.on('connect', () => {
                    console.log('Connected to socket.io gateway');
                    socket.emit('join', deviceId);

                    const container = document.getElementById('log-container');
                    container.innerHTML += '<div class="text-green-500 italic mb-1">[System] Real-time link established!</div>';
                });

                socket.on('log', (message) => {
                    const container = document.getElementById('log-container');
                    const div = document.createElement('div');
                    div.className = 'mb-1 text-slate-300';
                    div.innerHTML = `<span class="text-primary-500">$</span> ${message}`;
                    container.appendChild(div);
                    container.scrollTop = container.scrollHeight;
                });

                socket.on('qr', (qrDataUrl) => {
                    showQR(qrDataUrl);
                });

                socket.on('status', (data) => {
                    if (data.status === 'connected') {
                        showConnected(data.phone_number);
                        clearInterval(checkInterval);
                        clearInterval(qrInterval);
                        clearInterval(logInterval);
                    }
                });

                socket.on('connect_error', (err) => {
                    console.warn('Socket.io connection failed, falling back to polling:', err.message);
                });
            } catch (e) {
                console.warn('Socket.io init failed:', e);
            }

            async function fetchQR(force = false) {
                try {
                    const url = `/admin/devices/${deviceId}/qr${force ? '?force=true' : ''}`;
                    const response = await fetch(url);
                    const data = await response.json();

                    if (data.error) {
                        showError(data.error);
                        return;
                    }

                    if (data.qr) {
                        showQR(data.qr);
                        retryCount = 0;
                        // Keep polling for new QR codes (they expire)
                        if (!qrInterval) {
                            qrInterval = setInterval(() => fetchQR(false), 20000); // Refresh QR every 20 seconds
                        }
                    } else if (data.status === 'connected') {
                        showConnected(data.phone_number);
                        clearInterval(qrInterval);
                    } else if (data.status === 'initializing') {
                        retryCount++;
                        if (retryCount >= maxRetries) {
                            showError('Pembuatan QR code memakan waktu terlalu lama. Silakan klik tombol di bawah untuk mencoba inisialisasi ulang.');
                            document.getElementById('qr-error').classList.remove('hidden');
                        } else {
                            console.log('Masih memuat, mencoba lagi...');
                            setTimeout(() => fetchQR(false), 2000);
                        }
                    }
                } catch (error) {
                    showError('Gagal terhubung ke gateway. Pastikan gateway berjalan.');
                }
            }

            async function checkStatus() {
                try {
                    const response = await fetch(`/admin/devices/${deviceId}/status`);
                    const data = await response.json();

                    if (data.status === 'connected') {
                        showConnected(data.phone_number);
                        clearInterval(checkInterval);
                        clearInterval(qrInterval);
                        clearInterval(logInterval);
                    } else if (data.qr) {
                        // Status endpoint might also return QR
                        showQR(data.qr);
                    }
                } catch (error) {
                    console.error('Pengecekan status gagal:', error);
                }
            }

            async function fetchLogs() {
                try {
                    const response = await fetch(`/admin/devices/${deviceId}/logs`);
                    const data = await response.json();
                    const container = document.getElementById('log-container');

                    if (data.logs && data.logs.length > 0) {
                        container.innerHTML = data.logs.map(log => `<div class="mb-1 text-slate-300"> <span class="text-primary-500">$</span> ${log}</div>`).join('');
                        container.scrollTop = container.scrollHeight;
                    }
                } catch (error) {
                    // Ignore
                }
            }

            function showQR(qrData) {
                document.getElementById('qr-loading').classList.add('hidden');
                document.getElementById('qr-error').classList.add('hidden');
                document.getElementById('qr-connected').classList.add('hidden');
                document.getElementById('qr-code').classList.remove('hidden');
                document.getElementById('qr-image').src = qrData;
            }

            function showConnected(phoneNumber) {
                document.getElementById('qr-loading').classList.add('hidden');
                document.getElementById('qr-error').classList.add('hidden');
                document.getElementById('qr-code').classList.add('hidden');
                document.getElementById('qr-connected').classList.remove('hidden');
                document.getElementById('qr-instructions').classList.add('hidden');
                document.getElementById('connected-number').textContent = phoneNumber ? `Nomor: ${phoneNumber}` : 'Perangkat berhasil terhubung';

                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("admin.devices.index") }}';
                }, 2000);
            }

            function showError(message) {
                document.getElementById('qr-loading').classList.add('hidden');
                document.getElementById('qr-code').classList.add('hidden');
                document.getElementById('qr-connected').classList.add('hidden');
                document.getElementById('qr-error').classList.remove('hidden');
                document.getElementById('error-message').textContent = message;
            }

            function refreshQR() {
                retryCount = 0;
                document.getElementById('qr-error').classList.add('hidden');
                document.getElementById('qr-loading').classList.remove('hidden');
                fetchQR(true); // Force reset session
            }

            // Initial fetch and periodic status check
            fetchQR();
            checkInterval = setInterval(checkStatus, 2000);
            fetchLogs();
            logInterval = setInterval(fetchLogs, 3000);
        </script>
    @endpush
@endsection