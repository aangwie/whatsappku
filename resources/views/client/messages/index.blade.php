@extends('layouts.app')

@section('title', 'Kirim Pesan')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Kirim Pesan</h1>
    <p class="text-slate-400 mt-1">Kirim pesan WhatsApp melalui perangkat yang terhubung</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Send Message Form -->
    <div class="glass rounded-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-6">Tulis Pesan</h2>

        @if($devices->count() > 0)
            <form action="{{ route('client.messages.send') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="device_id" class="block text-sm font-medium text-slate-300 mb-2">Dari Perangkat</label>
                    <select id="device_id" name="device_id" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}">
                                {{ $device->name }} ({{ $device->phone_number }})
                            </option>
                        @endforeach
                    </select>
                    @error('device_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ waAge: '1-6' }">
                    <label for="wa_age" class="block text-sm font-medium text-slate-300 mb-2">Usia Nomor WhatsApp</label>
                    <select id="wa_age" name="wa_age" x-model="waAge"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                        <option value="1-6">1 - 6 Bulan</option>
                        <option value="6-12">6 - 12 Bulan</option>
                        <option value=">12">Lebih dari 12 Bulan</option>
                    </select>
                    <div class="mt-2 p-3 rounded-lg bg-slate-800/30 border border-slate-700">
                        <p class="text-sm text-slate-400 mb-1">Pengaturan Pengiriman:</p>
                        <template x-if="waAge === '1-6'">
                            <div class="text-xs text-slate-300 space-y-1">
                                <p>📨 Maks pesan per pengiriman: <span class="text-yellow-400 font-semibold">10 - 20 pesan</span></p>
                                <p>⏱️ Jeda antar pesan: <span class="text-yellow-400 font-semibold">5 - 10 menit</span></p>
                            </div>
                        </template>
                        <template x-if="waAge === '6-12'">
                            <div class="text-xs text-slate-300 space-y-1">
                                <p>📨 Maks pesan per pengiriman: <span class="text-primary-400 font-semibold">50 - 250 pesan</span></p>
                                <p>⏱️ Jeda antar pesan: <span class="text-primary-400 font-semibold">3 - 5 menit</span></p>
                            </div>
                        </template>
                        <template x-if="waAge === '>12'">
                            <div class="text-xs text-slate-300 space-y-1">
                                <p>📨 Maks pesan per pengiriman: <span class="text-green-400 font-semibold">250+ pesan</span></p>
                                <p>⏱️ Jeda antar pesan: <span class="text-green-400 font-semibold">2 - 3 menit</span></p>
                            </div>
                        </template>
                    </div>
                </div>

                <div x-data="{ type: 'individual' }">
                    <div class="mb-4 flex items-center gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="individual" x-model="type" class="w-4 h-4 text-primary-600 bg-slate-800 border-slate-600 focus:ring-primary-500">
                            <span class="text-sm text-slate-300">Individu</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="group" x-model="type" class="w-4 h-4 text-primary-600 bg-slate-800 border-slate-600 focus:ring-primary-500">
                            <span class="text-sm text-slate-300">Grup Kontak</span>
                        </label>
                    </div>

                    <div x-show="type === 'individual'">
                        <label for="recipient" class="block text-sm font-medium text-slate-300 mb-2">Nomor Tujuan</label>
                        <input type="text" id="recipient" name="recipient" value="{{ old('recipient') }}"
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                            placeholder="628123456789">
                        <p class="mt-1 text-sm text-slate-500">Kode negara + nomor, tanpa + atau spasi</p>
                        @error('recipient')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="type === 'group'" x-cloak>
                        <label for="group_id" class="block text-sm font-medium text-slate-300 mb-2">Pilih Grup</label>
                        <select id="group_id" name="group_id"
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                            <option value="">Pilih Grup Kontak</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->contacts_count }} kontak)</option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Pesan</label>
                    <textarea id="message" name="message" rows="4" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors resize-none"
                        placeholder="Ketik pesan Anda...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pesan
                </button>
            </form>
        @else
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-slate-400 mb-4">Tidak ada perangkat terhubung</p>
                <a href="{{ route('client.devices.index') }}" class="text-primary-400 hover:text-primary-300">Hubungkan perangkat dulu</a>
            </div>
        @endif
    </div>

    <!-- Recent Messages with DataTables -->
    <div class="glass rounded-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-white">Riwayat Pesan</h2>
            @if($allMessages->count() > 0)
                <form action="{{ route('client.messages.delete-all') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua riwayat pesan?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Semua
                    </button>
                </form>
            @endif
        </div>

        @if($allMessages->count() > 0)
            <div class="overflow-x-auto">
                <table id="messagesTable" class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-700">
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Tujuan</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Pesan</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Status</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @foreach($allMessages as $msg)
                            <tr class="hover:bg-slate-800/30">
                                <td class="py-3 px-2 text-white">{{ $msg->recipient }}</td>
                                <td class="py-3 px-2 text-slate-300 max-w-xs truncate" title="{{ $msg->content }}">{{ Str::limit($msg->content, 50) }}</td>
                                <td class="py-3 px-2">
                                    @if($msg->status === 'sent' || $msg->status === 'delivered')
                                        <span class="px-2 py-1 rounded-full bg-primary-500/20 text-primary-400 text-xs">Terkirim</span>
                                    @elseif($msg->status === 'failed')
                                        <span class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs">Gagal</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs">Menunggu</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-slate-400">{{ $msg->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p class="text-slate-400">Belum ada pesan</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#messagesTable').DataTable({
        order: [[3, 'desc']],
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            zeroRecords: "Tidak ada data yang cocok",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Berikutnya",
                previous: "Sebelumnya"
            }
        },
        dom: '<"flex flex-wrap items-center justify-between gap-4 mb-4"lf>rtip',
    });
});
</script>
@endpush
@endsection