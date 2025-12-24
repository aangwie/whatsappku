@extends('layouts.app')

@section('title', 'Dokumentasi API')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Dokumentasi API</h1>
        <p class="text-slate-400 mt-1">Panduan penggunaan API WhatsAppKu untuk mengirim pesan</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Documentation -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Overview -->
            <div class="glass rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-4">Gambaran Umum</h2>
                <p class="text-slate-300 mb-4">
                    API WhatsAppKu memungkinkan Anda mengirim pesan WhatsApp secara programatis dari aplikasi Anda.
                    Gunakan API key yang diberikan untuk mengautentikasi setiap permintaan.
                </p>
                <div class="p-4 rounded-lg bg-blue-500/10 border border-blue-500/20">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="text-sm text-blue-300 font-medium">Base URL</p>
                            <code class="text-sm text-slate-300">{{ url('/') }}</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authentication -->
            <div class="glass rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-4">Autentikasi</h2>
                <p class="text-slate-300 mb-4">
                    Semua permintaan API harus menyertakan <code
                        class="px-2 py-1 rounded bg-slate-800 text-primary-400">api_key</code> untuk autentikasi.
                    API key dapat dikirim melalui:
                </p>
                <ul class="space-y-2 text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="text-primary-400">•</span>
                        <span>Header: <code
                                class="px-2 py-1 rounded bg-slate-800 text-slate-300">X-API-Key: YOUR_API_KEY</code></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary-400">•</span>
                        <span>Body parameter: <code
                                class="px-2 py-1 rounded bg-slate-800 text-slate-300">api_key</code></span>
                    </li>
                </ul>
            </div>

            <!-- Send Message Endpoint -->
            <div class="glass rounded-xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 rounded-full bg-primary-500/20 text-primary-400 text-sm font-medium">POST</span>
                    <h2 class="text-xl font-semibold text-white">/send-message</h2>
                </div>
                <p class="text-slate-300 mb-6">Kirim pesan WhatsApp ke nomor tujuan.</p>

                <h3 class="text-lg font-medium text-white mb-3">Parameter Request</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-700">
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Parameter</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Tipe</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Wajib</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">host</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">URL host API (contoh: {{ url('/') }})</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">sender_number</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">Nomor pengirim yang terhubung (format: 628xxx)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">api_key</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">API key untuk autentikasi</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">recipient</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">Nomor penerima (format: 628xxx)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">message</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">Isi pesan yang akan dikirim</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="text-lg font-medium text-white mb-3">Contoh Request (cURL)</h3>
                <div class="relative">
                    <pre class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>curl -X POST {{ url('/send-message') }} \
      -H "Content-Type: application/json" \
      -d '{
        "host": "{{ url('/') }}",
        "sender_number": "628123456789",
        "api_key": "YOUR_API_KEY",
        "recipient": "628987654321",
        "message": "Halo dari WhatsAppKu!"
      }'</code></pre>
                    <button onclick="copyCode(this)"
                        class="absolute top-2 right-2 p-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </button>
                </div>

                <h3 class="text-lg font-medium text-white mt-6 mb-3">Contoh Request (PHP)</h3>
                <div class="relative">
                    <pre class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>&lt;?php
        $data = [
            'host' => '{{ url('/') }}',
            'sender_number' => '628123456789',
            'api_key' => 'YOUR_API_KEY',
            'recipient' => '628987654321',
            'message' => 'Halo dari WhatsAppKu!'
        ];

        $ch = curl_init('{{ url('/send-message') }}');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        echo $response;</code></pre>
                    <button onclick="copyCode(this)"
                        class="absolute top-2 right-2 p-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </button>
                </div>

                <h3 class="text-lg font-medium text-white mt-6 mb-3">Contoh Response Sukses</h3>
                <pre class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>{
            "success": true,
            "message": "Pesan berhasil dikirim",
            "data": {
                "message_id": "abc123xyz",
                "recipient": "628987654321",
                "status": "sent"
            }
        }</code></pre>

                <h3 class="text-lg font-medium text-white mt-6 mb-3">Contoh Response Error</h3>
                <pre class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>{
            "success": false,
            "error": "Perangkat tidak terhubung"
        }</code></pre>
            </div>

            <!-- Status Endpoint -->
            <div class="glass rounded-xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-400 text-sm font-medium">GET</span>
                    <h2 class="text-xl font-semibold text-white">/check-status</h2>
                </div>
                <p class="text-slate-300 mb-6">Cek status perangkat yang terhubung.</p>

                <h3 class="text-lg font-medium text-white mb-3">Parameter Request</h3>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-700">
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Parameter</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Tipe</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Wajib</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <tr>
                                <td class="py-3 px-4"><code class="text-primary-400">api_key</code></td>
                                <td class="py-3 px-4 text-slate-300">string</td>
                                <td class="py-3 px-4"><span
                                        class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Ya</span></td>
                                <td class="py-3 px-4 text-slate-300">API key untuk autentikasi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="text-lg font-medium text-white mb-3">Contoh Request</h3>
                <pre
                    class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>curl "{{ url('/check-status') }}?api_key=YOUR_API_KEY"</code></pre>

                <h3 class="text-lg font-medium text-white mt-6 mb-3">Contoh Response</h3>
                <pre class="p-4 rounded-lg bg-slate-900 text-slate-300 text-sm overflow-x-auto"><code>{
            "success": true,
            "data": {
                "devices": [
                    {
                        "id": 1,
                        "name": "HP Utama",
                        "phone_number": "628123456789",
                        "status": "connected"
                    }
                ],
                "total_devices": 1,
                "connected_devices": 1
            }
        }</code></pre>
            </div>

            <!-- Error Codes -->
            <div class="glass rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-4">Kode Error</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-700">
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">HTTP Code</th>
                                <th class="text-left py-3 px-4 text-slate-400 font-medium">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <tr>
                                <td class="py-3 px-4"><code class="text-yellow-400">401</code></td>
                                <td class="py-3 px-4 text-slate-300">API key tidak valid atau tidak disertakan</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-yellow-400">400</code></td>
                                <td class="py-3 px-4 text-slate-300">Parameter tidak lengkap atau tidak valid</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-yellow-400">404</code></td>
                                <td class="py-3 px-4 text-slate-300">Perangkat dengan sender_number tidak ditemukan</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4"><code class="text-red-400">500</code></td>
                                <td class="py-3 px-4 text-slate-300">Error server internal</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Your API Key -->
            @if(auth()->user()->isClient())
                <div class="glass rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">API Key Anda</h3>
                    <div class="space-y-3">
                        <code
                            class="block p-3 rounded-lg bg-slate-800 text-slate-300 text-xs break-all">{{ auth()->user()->api_key }}</code>
                        <button onclick="copyToClipboard('{{ auth()->user()->api_key }}')"
                            class="w-full px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Salin API Key
                        </button>
                    </div>
                </div>
            @endif

            <!-- Quick Links -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Navigasi Cepat</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            POST /send-message
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            GET /check-status
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Rate Limits -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Batas Penggunaan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Request per menit</span>
                        <span class="text-white font-medium">60</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Request per hari</span>
                        <span class="text-white font-medium">10.000</span>
                    </div>
                </div>
            </div>

            <!-- Support -->
            <div class="p-4 rounded-lg bg-primary-500/10 border border-primary-500/20">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-primary-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <div>
                        <p class="text-sm text-primary-300 font-medium">Butuh Bantuan?</p>
                        <p class="text-sm text-slate-400 mt-1">Hubungi tim support kami jika ada pertanyaan tentang API.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    alert('Berhasil disalin!');
                });
            }

            function copyCode(button) {
                const pre = button.previousElementSibling;
                const code = pre.querySelector('code').innerText;
                navigator.clipboard.writeText(code).then(() => {
                    button.innerHTML = '<svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                    setTimeout(() => {
                        button.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>';
                    }, 2000);
                });
            }
        </script>
    @endpush
@endsection