@extends('layouts.app')

@section('title', 'Dasbor Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Dasbor</h1>
        <p class="text-slate-400 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Connection Status Notification -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 rounded-xl {{ $connectionType === 'HTTPS' ? 'bg-primary-500/10 border border-primary-500/20 text-primary-400' : 'bg-blue-500/10 border border-blue-500/20 text-blue-400' }}">
            <div class="flex items-center gap-3">
                @if($connectionType === 'HTTPS')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @endif
                <div>
                    <p class="text-sm font-medium">
                        {{ $connectionMode === 'Forced' ? 'Preferensi Koneksi Diterapkan' : 'Mode Otomatis' }} ({{ $connectionMode }}) - 
                        Koneksi {{ $connectionType }} sedang aktif.
                    </p>
                    <p class="text-xs opacity-70 mt-0.5">Ubah pengaturan untuk memaksa HTTP atau HTTPS di bawah ini.</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider opacity-60">Paksa Koneksi:</span>
                <select id="https-toggle" class="bg-slate-900/50 border border-current/20 rounded-lg text-xs font-medium focus:ring-0 focus:border-current/40 py-1 pl-2 pr-8 cursor-pointer transition-all">
                    <option value="null" {{ is_null($forceHttps) ? 'selected' : '' }}>Otomatis (Default)</option>
                    <option value="false" {{ $forceHttps === 'false' ? 'selected' : '' }}>Selalu HTTP</option>
                    <option value="true" {{ $forceHttps === 'true' ? 'selected' : '' }}>Selalu HTTPS</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Clients -->
        <div class="glass rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Klien</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $totalClients }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary-400">{{ $activeClients }} aktif</span>
                <span class="text-slate-500 mx-2">•</span>
                <span class="text-slate-400">{{ $totalClients - $activeClients }} nonaktif</span>
            </div>
        </div>

        <!-- Total Devices -->
        <div class="glass rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Perangkat</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $totalDevices }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary-400">{{ $connectedDevices }} terhubung</span>
                <span class="text-slate-500 mx-2">•</span>
                <span class="text-slate-400">{{ $totalDevices - $connectedDevices }} offline</span>
            </div>
        </div>

        <!-- Connected Devices -->
        <div class="glass rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Terhubung Sekarang</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $connectedDevices }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-primary-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                @if($connectedDevices > 0)
                    <span class="inline-flex items-center gap-1 text-sm text-primary-400">
                        <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                        Koneksi aktif
                    </span>
                @else
                    <span class="text-sm text-slate-400">Tidak ada koneksi aktif</span>
                @endif
            </div>
        </div>

        <!-- Gateway Status -->
        <div class="glass rounded-xl p-6" id="gateway-status-widget">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Status Gateway</p>
                    <p class="text-xl font-bold mt-1 text-slate-300" id="gw-status-text">
                        Memeriksa...
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-slate-700/50 flex items-center justify-center transition-colors"
                    id="gw-status-icon">
                    <svg class="w-6 h-6 text-slate-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 text-sm text-slate-400 break-words" id="gw-status-msg">
                Menghubungkan ke Node.js Gateway...
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glass rounded-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.clients.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Klien Baru
            </a>
            <a href="{{ route('admin.messages.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                Kirim Pesan Uji
            </a>
        </div>
    </div>

    <!-- API Access Card -->
    <div class="glass rounded-xl p-6 mt-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-white">Akses API (Admin)</h2>
            <span class="px-2 py-1 rounded text-xs font-mono bg-blue-500/20 text-blue-400">REST API</span>
        </div>
        <div class="bg-slate-900/50 rounded-lg p-4 border border-slate-700">
            <p class="text-slate-400 text-sm mb-2">Gunakan API Key ini untuk integrasi pihak ketiga:</p>
            <div class="flex items-center gap-3">
                <input type="password" readonly value="{{ auth()->user()->api_key }}" id="api_key_input"
                    class="flex-1 bg-transparent border-none text-primary-400 font-mono focus:ring-0 cursor-default" />
                <button onclick="toggleApiKey()" class="text-slate-400 hover:text-white transition-colors">
                    <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
                <div class="w-px h-6 bg-slate-700"></div>
                <button onclick="copyApiKey()"
                    class="flex items-center gap-2 px-3 py-1 rounded bg-slate-800 hover:bg-slate-700 text-white text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copy
                </button>
            </div>
        </div>
        <p class="text-slate-500 text-xs mt-3">
            <span class="text-red-400 font-bold">PENTING:</span> Jangan bagikan API Key ini kepada siapapun. API Key
            memberikan akses penuh ke perangkat Anda.
        </p>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function () {
                // Connection Toggle
                $('#https-toggle').on('change', function() {
                    const value = $(this).val();
                    const $select = $(this);
                    $select.prop('disabled', true);

                    $.ajax({
                        url: "{{ route('admin.settings.https.update') }}",
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            force_https: value
                        },
                        success: function(response) {
                            if (response.success) {
                                // Reload to apply changes (forcing redirect if needed)
                                window.location.reload();
                            }
                        },
                        error: function(xhr) {
                            alert('Gagal memperbarui pengaturan koneksi.');
                            $select.prop('disabled', false);
                        }
                    });
                });

                // Check Gateway Status
                $.ajax({
                    url: "{{ route('admin.gateway.status') }}",
                    method: 'GET',
                    timeout: 5000,
                    success: function (response) {
                        const isOnline = response.online;
                        const data = response.data || {};
                        const colorClass = isOnline ? 'text-primary-400' : 'text-red-400';
                        const bgClass = isOnline ? 'bg-primary-500/20' : 'bg-red-500/20';

                        const iconOnline = `<svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
                        const iconOffline = `<svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;

                        $('#gw-status-text').removeClass('text-slate-300').addClass(colorClass).text(isOnline ? 'Online' : 'Offline');
                        $('#gw-status-icon').removeClass('bg-slate-700/50').addClass(bgClass).html(isOnline ? iconOnline : iconOffline);
                        $('#gw-status-msg').html(response.message);
                    },
                    error: function (xhr) {
                        const iconError = `<svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>`;
                        $('#gw-status-text').removeClass('text-slate-300').addClass('text-red-400').text('Error');
                        $('#gw-status-icon').removeClass('bg-slate-700/50').addClass('bg-red-500/20').html(iconError);
                        $('#gw-status-msg').text('Gagal menghubungi backend dashboard.');
                    }
                });
            });

            function toggleApiKey() {
                const input = document.getElementById('api_key_input');
                const icon = document.getElementById('eye-icon');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.411m0 0L21 21m-4.225-4.225a3.5 3.5 0 00-4.775-4.775M15.113 15.113a3.5 3.5 0 01-4.898-4.898" />';
                } else {
                    input.type = 'password';
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
                }
            }

            function copyApiKey() {
                const input = document.getElementById('api_key_input');
                navigator.clipboard.writeText(input.value).then(() => {
                    alert('API Key berhasil disalin ke clipboard!');
                }).catch(err => {
                    console.error('Gagal menyalin:', err);
                });
            }
        </script>
    @endpush
@endsection