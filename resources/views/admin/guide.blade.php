@extends('layouts.app')

@section('title', 'Panduan Instalasi')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Panduan Instalasi</h1>
        <p class="text-slate-400 mt-1">Langkah-langkah menjalankan WhatsAppKu di berbagai lingkungan</p>
    </div>

    <div class="space-y-8">
        <!-- Localhost Section -->
        <div class="glass rounded-xl p-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Instalasi di Localhost</h2>
                    <p class="text-slate-400">Cocok untuk pengembangan dan pengujian lokal (Windows/macOS/Linux)</p>
                </div>
            </div>

            <div class="space-y-6 text-slate-300">
                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center text-xs">1</span>
                        Persyaratan Sistem
                    </h3>
                    <ul class="list-disc list-inside ml-8 space-y-1">
                        <li>PHP 8.2 atau lebih tinggi</li>
                        <li>MySQL / MariaDB</li>
                        <li>Node.js 18 atau lebih tinggi</li>
                        <li>Composer</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center text-xs">2</span>
                        Langkah Jalankan Aplikasi
                    </h3>
                    <div class="bg-slate-950 rounded-lg p-4 font-mono text-sm space-y-4">
                        <div>
                            <p class="text-slate-500 mb-1"># 1. Jalankan Laravel (Main App)</p>
                            <p class="text-primary-400">php artisan serve</p>
                        </div>
                        <div>
                            <p class="text-slate-500 mb-1"># 2. Jalankan Node.js Gateway (WhatsApp Engine)</p>
                            <p class="text-primary-400">node server.js</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-lg bg-yellow-500/10 border border-yellow-500/20">
                    <p class="text-sm text-yellow-300">
                        <strong>Catatan:</strong> Pastikan Anda telah mengonfigurasi <code
                            class="text-white">WHATSAPP_GATEWAY_URL</code> di file <code class="text-white">.env</code>
                        sesuai dengan port yang berjalan (default: http://localhost:3123).
                    </p>
                </div>
            </div>
        </div>

        <!-- Shared Hosting Section -->
        <div class="glass rounded-xl p-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-primary-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Instalasi di Shared Hosting (cPanel)</h2>
                    <p class="text-slate-400">Cara menjalankan engine Node.js di server hosting</p>
                </div>
            </div>

            <div class="space-y-6 text-slate-300">
                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-primary-500 text-white flex items-center justify-center text-xs">1</span>
                        Persiapan Domain/Subdomain
                    </h3>
                    <p class="ml-8">Buatlah subdomain khusus untuk gateway, misalnya: <code
                            class="text-white">gateway.domainanda.com</code>. Arahkan direktori subdomain tersebut ke folder
                        project WhatsAppKu.</p>
                </div>

                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-primary-500 text-white flex items-center justify-center text-xs">2</span>
                        Setup Node.js App di cPanel
                    </h3>
                    <ul class="list-decimal list-outside ml-12 space-y-2">
                        <li>Cari menu <strong class="text-white">Setup Node.js App</strong> di cPanel.</li>
                        <li>Klik <strong class="text-white">Create Application</strong>.</li>
                        <li>Pilih <strong class="text-white">Node.js version</strong> (disarankan 18 atau 20).</li>
                        <li>Application mode: <strong class="text-white">Production</strong>.</li>
                        <li>Application root: Isi dengan folder project Anda.</li>
                        <li>Application URL: Pilih subdomain yang sudah dibuat tadi.</li>
                        <li>Application startup file: Isi dengan <strong class="text-white">server.js</strong>.</li>
                        <li>Klik <strong class="text-white">Create</strong>.</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-primary-500 text-white flex items-center justify-center text-xs">3</span>
                        Install Dependencies
                    </h3>
                    <p class="ml-8">Setelah aplikasi dibuat, scroll ke bawah ke bagian "Detected configuration files" dan
                        klik tombol <strong class="text-white">Run NPM Install</strong>. Tunggu sampai selesai.</p>
                </div>

                <div class="p-4 rounded-lg bg-red-500/10 border border-red-500/20">
                    <p class="text-sm text-red-300 font-bold mb-1">PENTING: Port & Firewall</p>
                    <p class="text-sm text-slate-400">
                        Beberapa hosting menutup port costume (3123). Disarankan untuk menggunakan fitur <strong
                            class="text-white">CloudLinux Passenger</strong> (Node.js App) yang secara otomatis melakukan
                        reverse proxy sehingga aplikasi berjalan di port 80/443 standar melalui subdomain tersebut.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection