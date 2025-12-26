@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Dasbor</h1>
    <p class="text-slate-400 mt-1">Selamat datang kembali, {{ $user->name }}!</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Device Limit -->
    <div class="glass rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm">Penggunaan Perangkat</p>
                @if($user->is_device_active)
                    <p class="text-3xl font-bold text-white mt-1">{{ $devices->count() }}/{{ $user->device_limit }}</p>
                @else
                    <p class="text-3xl font-bold text-white mt-1">0/0</p>
                @endif
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Connected Devices -->
    <div class="glass rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm">Terhubung</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $connectedDevices }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Messages -->
    <div class="glass rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm">Total Pesan</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $totalMessages }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Sent Messages -->
    <div class="glass rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm">Berhasil Terkirim</p>
                <p class="text-3xl font-bold text-white mt-1">{{ $sentMessages }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-500/20 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- API Key Section -->
<div class="glass rounded-xl p-6 mb-8">
    <h2 class="text-xl font-semibold text-white mb-4">API Key Anda</h2>
    <div class="flex items-center gap-4 flex-wrap">
        <code class="flex-1 min-w-0 px-4 py-3 rounded-lg bg-slate-800 text-slate-300 text-sm overflow-x-auto">{{ $user->api_key }}</code>
        <button onclick="copyToClipboard('{{ $user->api_key }}')" class="px-4 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-medium transition-colors whitespace-nowrap flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            Salin
        </button>
    </div>
    <p class="text-sm text-slate-500 mt-3">Gunakan key ini untuk mengautentikasi permintaan API. Jaga kerahasiaannya!</p>
</div>

<!-- Devices List -->
<div class="glass rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-white">Perangkat Anda</h2>
        @if($user->canAddDevice())
            <a href="{{ route('client.devices.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Perangkat
            </a>
        @endif
    </div>

    @if($devices->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($devices as $device)
                <div class="p-4 rounded-lg bg-slate-800/50 border border-slate-700">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-medium text-white">{{ $device->name }}</p>
                            <p class="text-sm text-slate-400">{{ $device->phone_number ?? 'Belum terhubung' }}</p>
                        </div>
                        @if($device->isConnected())
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-primary-500/20 text-primary-400 text-xs">
                                <span class="w-1.5 h-1.5 bg-primary-400 rounded-full animate-pulse"></span>
                                Terhubung
                            </span>
                        @elseif($device->isPending())
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs">
                                Menunggu
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-slate-500/20 text-slate-400 text-xs">
                                Offline
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if(!$device->isConnected())
                            <a href="{{ route('client.devices.connect', $device) }}" class="flex-1 px-3 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm text-center transition-colors">
                                Hubungkan
                            </a>
                        @else
                            <form action="{{ route('client.devices.disconnect', $device) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white text-sm transition-colors">
                                    Putuskan
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('client.devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Hapus perangkat ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg bg-slate-700 hover:bg-red-600 text-slate-400 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <p class="text-slate-400 mb-4">Belum ada perangkat</p>
            @if($user->canAddDevice())
                <a href="{{ route('client.devices.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Tambah Perangkat Pertama
                </a>
            @endif
        </div>
    @endif
</div>

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('API Key berhasil disalin!');
    });
}
</script>
@endpush
@endsection
