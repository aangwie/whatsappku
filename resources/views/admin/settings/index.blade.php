@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Pengaturan Sistem</h2>
                <p class="text-slate-400 mt-1">Konfigurasi URL Gateway dan pengaturan lainnya</p>
            </div>
        </div>

        <!-- Settings Card -->
        <div class="glass rounded-2xl p-6 border border-slate-700/50">
            @if(session('success'))
                <div
                    class="mb-6 p-4 rounded-lg bg-primary-600/20 border border-primary-500/30 text-primary-300 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-600/20 border border-red-500/30 text-red-300 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-700 pb-2">
                        <h3 class="text-lg font-medium text-white">WhatsApp Gateway</h3>
                        <button type="button" onclick="showCronjobTutorial()"
                            class="text-sm text-primary-400 hover:text-primary-300 flex items-center gap-1 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Petunjuk Cronjob
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="gateway_url" class="block text-sm font-medium text-slate-300 mb-2">URL
                                Gateway</label>
                            <input type="url" id="gateway_url" name="gateway_url"
                                value="{{ old('gateway_url', $gatewayUrl) }}"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="http://localhost:3123 atau https://gateway.domain.com">
                            <p class="mt-2 text-sm text-slate-500">
                                Masukkan URL tempat service Gateway berjalan. <br>
                                - Gunakan <code>http://localhost:3123</code> untuk Localhost / VPS.<br>
                                - Gunakan <code>https://subdomain.domain.com</code> untuk Shared Hosting.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6">
                        <div>
                            <label for="auto_delete_hours" class="block text-sm font-medium text-slate-300 mb-2">Hapus Pesan
                                Otomatis</label>
                            <select id="auto_delete_hours" name="auto_delete_hours"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                                <option value="0" {{ $autoDeleteHours == 0 ? 'selected' : '' }}>Nonaktif</option>
                                <option value="6" {{ $autoDeleteHours == 6 ? 'selected' : '' }}>Setiap 6 Jam</option>
                                <option value="24" {{ $autoDeleteHours == 24 ? 'selected' : '' }}>Setiap 1 Hari</option>
                                <option value="72" {{ $autoDeleteHours == 72 ? 'selected' : '' }}>Setiap 3 Hari</option>
                                <option value="168" {{ $autoDeleteHours == 168 ? 'selected' : '' }}>Setiap 1 Minggu</option>
                                <option value="720" {{ $autoDeleteHours == 720 ? 'selected' : '' }}>Setiap 1 Bulan</option>
                            </select>
                            <p class="mt-2 text-sm text-slate-500">Pilih durasi waktu pesan akan disimpan sebelum dihapus
                                otomatis oleh sistem.</p>
                        </div>
                        <div>
                            <label for="whatsapp_cs_number" class="block text-sm font-medium text-slate-300 mb-2">Nomor
                                WhatsApp CS</label>
                            <input type="text" id="whatsapp_cs_number" name="whatsapp_cs_number"
                                value="{{ old('whatsapp_cs_number', $whatsappCsNumber) }}"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="628123456789">
                            <p class="mt-2 text-sm text-slate-500">Masukkan nomor WhatsApp CS (awali dengan kode negara,
                                misal: 62).</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700">
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-primary-500 to-primary-600 text-white font-medium hover:from-primary-600 hover:to-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-slate-900 transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>

            <div class="mt-12 pt-8 border-t border-slate-700">
                <h3 class="text-lg font-medium text-white mb-4">Favicon Aplikasi</h3>
                <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="flex-shrink-0">
                            <div
                                class="w-16 h-16 rounded-lg bg-slate-900 flex items-center justify-center border border-slate-700 overflow-hidden p-2">
                                @php
                                    $base64Favicon = \App\Models\Setting::getValue('favicon');
                                @endphp
                                @if($base64Favicon)
                                    <img src="{{ $base64Favicon }}" alt="Current Favicon" class="max-w-full max-h-full">
                                @else
                                    <img src="{{ asset('storage/logo.ico') }}?v={{ time() }}" alt="Current Favicon"
                                        class="max-w-full max-h-full">
                                @endif
                            </div>
                            <p class="text-xs text-center text-slate-500 mt-2">Preview</p>
                        </div>
                        <div class="flex-1">
                            <form action="{{ route('admin.settings.favicon') }}" method="POST" enctype="multipart/form-data"
                                class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Pilih File (PNG, JPG,
                                        JPEG)</label>
                                    <input type="file" name="favicon" accept="image/png, image/jpeg" required
                                        class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-600 file:text-white hover:file:bg-primary-700 transition-all cursor-pointer">
                                    <p class="mt-2 text-xs text-slate-500">Hanya format PNG, JPG, JPEG. Maksimal 200KB.
                                        Gambar akan disimpan dalam format base64 di database.</p>
                                </div>
                                <button type="submit"
                                    class="px-6 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium transition-all">
                                    Perbarui Favicon
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-700">
                <h3 class="text-lg font-medium text-white mb-4">Pemeliharaan Server</h3>
                <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-white font-medium">Hubungkan Folder Storage</p>
                            <p class="text-sm text-slate-400 mt-1">Gunakan ini jika logo atau gambar tidak muncul di hosting
                                (menjalankan <code>storage:link</code>).</p>
                        </div>
                        <form action="{{ route('admin.settings.storage-link') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full md:w-auto px-6 py-2.5 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-medium transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.172 13.828a4 4 0 015.656 0l4 4a4 4 0 01-5.656 5.656l-1.102 1.101" />
                                </svg>
                                Hubungkan Storage
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function showCronjobTutorial() {
            Swal.fire({
                title: '<span class="text-white">Petunjuk Pengaturan Cronjob</span>',
                background: '#1e293b',
                color: '#cbd5e1',
                width: '800px',
                html: `
                            <div class="text-left space-y-6 text-sm overflow-y-auto max-h-[60vh] pr-2 custom-scrollbar text-white">
                                <section>
                                    <h4 class="text-primary-400 font-bold mb-2">1. Localhost (Windows)</h4>
                                    <p class="mb-2">Gunakan <strong>Task Scheduler</strong> Windows:</p>
                                    <ul class="list-disc list-inside space-y-1 text-slate-300">
                                        <li>Buka Task Scheduler.</li>
                                        <li>Buat Basic Task baru namanya "WhatsAppKu-Cleanup".</li>
                                        <li>Trigger: Daily atau Hourly.</li>
                                        <li>Action: Start a program.</li>
                                        <li>Program/script: <code class="bg-slate-900 px-1 rounded text-primary-300 font-mono">php</code></li>
                                        <li>Arguments: <code class="bg-slate-900 px-1 rounded text-primary-300 font-mono">c:\\xampp\\htdocs\\whatsappku\\artisan schedule:run</code></li>
                                    </ul>
                                    <p class="mt-2 italic text-xs text-slate-400">Atau gunakan terminal: <code>php artisan schedule:work</code> selama pengembangan.</p>
                                </section>

                                <section>
                                    <h4 class="text-primary-400 font-bold mb-2">2. Shared Hosting (cPanel)</h4>
                                    <p class="mb-2">Gunakan menu <strong>Cron Jobs</strong> di cPanel:</p>
                                    <ul class="list-disc list-inside space-y-1 text-slate-300">
                                        <li>Pilih Common Settings: <strong>Once Per Minute (* * * * *)</strong>.</li>
                                        <li>Command (Sesuaikan path):<br>
                                            <code class="block bg-slate-900 p-2 mt-1 rounded border border-slate-700 break-all text-primary-300 font-mono text-xs">/usr/local/bin/php /home/username/public_html/artisan schedule:run >> /dev/null 2>&1</code>
                                        </li>
                                    </ul>
                                    <p class="mt-2 text-xs text-slate-400">Ganti <code>/home/username/public_html</code> dengan path root aplikasi Anda di server.</p>
                                </section>

                                <section class="bg-primary-900/20 p-3 rounded-lg border border-primary-500/30">
                                    <p class="text-primary-300"><strong>Penting:</strong> Fitur hapus otomatis memerlukan Scheduler tetap aktif untuk mengecek pesan setiap jam. Pastikan perintah <code>schedule:run</code> sudah terdaftar.</p>
                                </section>
                            </div>
                        `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#10b981',
            });
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #0f172a;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }
    </style>
@endpush