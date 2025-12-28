@extends('layouts.app')

@section('title', 'Perangkat')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white">Semua Perangkat</h1>
            <p class="text-slate-400 mt-1">Kelola semua perangkat WhatsApp klien</p>
        </div>
        @if($canAddDevice)
            <a href="{{ route('admin.devices.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors w-full sm:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Perangkat
            </a>
        @else
            <span class="text-slate-400 text-sm">Batas perangkat tercapai ({{ auth()->user()->device_limit }})</span>
        @endif
    </div>

    @if($devices->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($devices as $device)
                <div class="glass rounded-xl p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-xl {{ $device->isConnected() ? 'bg-primary-500/20' : 'bg-slate-700' }} flex items-center justify-center">
                                <svg class="w-6 h-6 {{ $device->isConnected() ? 'text-primary-400' : 'text-slate-400' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-white">{{ $device->name }}</p>
                                <p class="text-sm text-slate-400">{{ $device->phone_number ?? 'Belum ditautkan' }}</p>
                                <div class="mt-1 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="text-xs text-slate-500">{{ $device->user->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        @if($device->isConnected())
                            <div class="flex items-center gap-2 text-primary-400">
                                <span class="w-2 h-2 bg-primary-400 rounded-full animate-pulse"></span>
                                <span class="text-sm font-medium">Terhubung</span>
                            </div>
                            @if($device->last_connected_at)
                                <p class="text-xs text-slate-500 mt-1">Sejak {{ $device->last_connected_at->diffForHumans() }}</p>
                            @endif
                        @elseif($device->isPending())
                            <div class="flex items-center gap-2 text-yellow-400">
                                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                                <span class="text-sm font-medium">Menunggu scan</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2 text-slate-400">
                                <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                                <span class="text-sm font-medium">Tidak terhubung</span>
                            </div>
                        @endif

                        @if($device->webhook_url)
                            <div class="mt-2 flex items-center gap-1.5 text-blue-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.172 13.828a4 4 0 015.656 0l4-4a4 4 0 11-5.656-5.656l-1.102 1.101" />
                                </svg>
                                <span class="text-xs font-medium">Webhook Aktif</span>
                                <button onclick="testWebhook('{{ route('admin.devices.test-webhook', $device) }}', this)"
                                    class="ml-2 p-1 rounded-md bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 transition-colors"
                                    title="Test Webhook">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if(!$device->isConnected())
                            <a href="{{ route('admin.devices.connect', $device) }}"
                                class="flex-1 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium text-center transition-colors">
                                Hubungkan
                            </a>
                        @else
                            <form action="{{ route('admin.devices.disconnect', $device) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-2 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium transition-colors">
                                    Putuskan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.devices.edit', $device) }}"
                            class="p-2 rounded-lg bg-slate-700 hover:bg-primary-600 text-slate-400 hover:text-white transition-colors"
                            title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>

                        <form action="{{ route('admin.devices.destroy', $device) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 rounded-lg bg-slate-700 hover:bg-red-600 text-slate-400 hover:text-white transition-colors"
                                title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="glass rounded-xl p-12 text-center">
            <svg class="w-20 h-20 text-slate-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Perangkat</h3>
            <p class="text-slate-400 mb-6">Tambahkan perangkat untuk mulai mengirim pesan WhatsApp</p>
            <a href="{{ route('admin.devices.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Perangkat Pertama
            </a>
        </div>
    @endif
@endsection
@push('scripts')
    <script>
        function testWebhook(url, btn) {
            if (btn.disabled) return;

            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Webhook delivered successfully!');
                    } else {
                        alert('Webhook test failed: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to connect to gateway');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                });
        }
    </script>
@endpush