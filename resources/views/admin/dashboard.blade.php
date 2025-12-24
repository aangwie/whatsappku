@extends('layouts.app')

@section('title', 'Dasbor Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Dasbor</h1>
        <p class="text-slate-400 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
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
    @push('scripts')
        <script>
            $(document).ready(function () {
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
        </script>
    @endpush
@endsection