@extends('layouts.app')

@section('title', 'Kirim Pesan')

@section('content')
<style>
    /* Fix SweetAlert2 Radio Text Color in Dark Mode */
    .swal2-radio label {
        color: #e2e8f0 !important; /* Slate 200 */
        margin-right: 1.5rem;
    }
    .swal2-popup {
        border: 1px solid #334155;
    }
    /* If SweetAlert input creates a white box, let's fix that too */
    .swal2-input, .swal2-file, .swal2-textarea, .swal2-select, .swal2-radio, .swal2-checkbox {
        background: transparent !important;
    }
</style>
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Kirim Pesan</h1>
    <p class="text-slate-400 mt-1">Uji pengiriman pesan melalui perangkat yang terhubung</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Send Message Form -->
    <div class="glass rounded-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-6">Tulis Pesan</h2>

        <form action="{{ route('admin.messages.send') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="device_id" class="block text-sm font-medium text-slate-300 mb-2">Pilih Perangkat</label>
                <select id="device_id" name="device_id" required
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                    <option value="">Pilih perangkat...</option>
                    @if($adminDevices->count() > 0)
                        <optgroup label="Perangkat Saya (Admin)">
                            @foreach($adminDevices as $device)
                                <option value="{{ $device->id }}">
                                    {{ $device->name }} ({{ $device->phone_number ?? 'Belum ada nomor' }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                    
                    @if($clients->count() > 0)
                        <optgroup label="Perangkat Client">
                            @foreach($clients as $client)
                                @foreach($client->devices as $device)
                                    <option value="{{ $device->id }}">
                                        {{ $client->name }} - {{ $device->name }} ({{ $device->phone_number ?? 'Belum ada nomor' }})
                                    </option>
                                @endforeach
                            @endforeach
                        </optgroup>
                    @endif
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
                    <p class="mt-1 text-sm text-slate-500">Format: Kode negara + nomor (tanpa + atau spasi)</p>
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
                    placeholder="Ketik pesan Anda di sini...">{{ old('message') }}</textarea>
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
    </div>

    <!-- Recent Messages with DataTables -->
    <div class="glass rounded-xl p-6">
        <div class="flex flex-col gap-4 mb-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-white">Riwayat Pesan</h2>
                @if($recentMessages->count() > 0)
                    <button type="button" onclick="confirmDeleteAll()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-medium transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus Semua
                    </button>
                    <form id="deleteAllForm" action="{{ route('admin.messages.delete-all') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="target" id="deleteTarget" value="all">
                    </form>
                @endif
            </div>

            <form action="{{ route('admin.messages.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <select name="filter_user" onchange="this.form.submit()" class="flex-1 px-3 py-2 rounded-lg bg-slate-800/50 border border-slate-600 text-white text-sm focus:outline-none focus:border-primary-500">
                    <option value="">Semua Riwayat</option>
                    <option value="admin" {{ request('filter_user') == 'admin' ? 'selected' : '' }}>Admin (Saya)</option>
                    <option value="clients" {{ request('filter_user') == 'clients' ? 'selected' : '' }}>Semua Client</option>
                    @if($clients->count() > 0)
                        <optgroup label="Per Client">
                            @foreach($clients as $client)
                                <option value="client_{{ $client->id }}" {{ request('filter_user') == 'client_'.$client->id ? 'selected' : '' }}>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
            </form>
        </div>

        @if($recentMessages->count() > 0)
            <div class="overflow-x-auto">
                <table id="adminMessagesTable" class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-700">
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">User</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Tujuan</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Status</th>
                            <th class="text-left py-3 px-2 text-slate-400 font-medium">Waktu</th>
                            <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @foreach($recentMessages as $message)
                            <tr class="hover:bg-slate-800/30">
                                <td class="py-3 px-2 text-slate-300">
                                    {{ $message->user->name ?? 'Unknown' }}
                                    @if($message->user_id == auth()->id())
                                        <span class="text-xs text-primary-400">(Me)</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-white">{{ $message->recipient }}</td>
                                <td class="py-3 px-2">
                                    @if($message->status === 'sent' || $message->status === 'delivered')
                                        <span class="px-2 py-1 rounded-full bg-primary-500/20 text-primary-400 text-xs">Terkirim</span>
                                    @elseif($message->status === 'failed')
                                        <span class="px-2 py-1 rounded-full bg-red-500/20 text-red-400 text-xs cursor-pointer" title="{{ $message->error_message }}">Gagal</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs">Menunggu</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-slate-400">{{ $message->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</td>
                                <td class="py-3 px-2 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button onclick='showDetail(@json($message))' class="p-1.5 text-slate-400 hover:text-primary-400 hover:bg-slate-800 rounded-lg transition-colors" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pesan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-800 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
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

<!-- Modal Detail Message -->
<div id="messageDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeDetailModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-slate-700">
            <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-white mb-4" id="modal-title">Detail Pesan</h3>
                        <div class="space-y-3 text-sm">
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Pengirim:</span>
                                <span class="text-white col-span-2 font-mono" id="detailUser"></span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Tujuan:</span>
                                <span class="text-white col-span-2 font-mono" id="detailRecipient"></span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Status:</span>
                                <span class="col-span-2" id="detailStatus"></span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="text-slate-400">Waktu:</span>
                                <span class="text-white col-span-2" id="detailTime"></span>
                            </div>
                            <div class="border-t border-slate-700 my-2 pt-2">
                                <span class="block text-slate-400 mb-1">Isi Pesan:</span>
                                <div class="bg-slate-900 p-3 rounded text-slate-300 whitespace-pre-wrap max-h-48 overflow-y-auto" id="detailContent"></div>
                            </div>
                            <div id="errorSection" class="hidden border-t border-slate-700 my-2 pt-2">
                                <span class="block text-red-400 mb-1">Error Log:</span>
                                <div class="bg-red-900/20 text-red-200 p-3 rounded text-xs font-mono break-all" id="detailError"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-slate-900/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary-600 text-base font-medium text-white hover:bg-primary-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors" onclick="closeDetailModal()">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showDetail(message) {
        document.getElementById('detailUser').textContent = message.user ? message.user.name : 'Unknown';
        document.getElementById('detailRecipient').textContent = message.recipient;
        document.getElementById('detailTime').textContent = new Date(message.created_at).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' });
        document.getElementById('detailContent').textContent = message.content;
        
        const statusEl = document.getElementById('detailStatus');
        if (message.status === 'sent' || message.status === 'delivered') {
            statusEl.innerHTML = '<span class="text-primary-400">Terkirim</span>';
        } else if (message.status === 'failed') {
            statusEl.innerHTML = '<span class="text-red-400">Gagal</span>';
        } else {
            statusEl.innerHTML = '<span class="text-yellow-400">Menunggu</span>';
        }

        const errorSection = document.getElementById('errorSection');
        if (message.status === 'failed' && message.error_message) {
            document.getElementById('detailError').textContent = message.error_message;
            errorSection.classList.remove('hidden');
        } else {
            errorSection.classList.add('hidden');
        }

        document.getElementById('messageDetailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('messageDetailModal').classList.add('hidden');
    }

    function confirmDeleteAll() {
        const filter = document.querySelector('select[name="filter_user"]').value;
        let deleteTarget = 'all';

        // SweetAlert config based on current filter
        let swalConfig = {
            title: 'Hapus Riwayat Pesan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#1e293b',
            color: '#fff'
        };

        if (filter.startsWith('client_')) {
            swalConfig.text = 'Anda akan menghapus riwayat pesan untuk client yang dipilih.';
            deleteTarget = filter;
        } else if (filter === 'admin') {
            swalConfig.text = 'Anda akan menghapus riwayat pesan Admin (Saya).';
            deleteTarget = 'admin';
        } else if (filter === 'clients') {
            swalConfig.text = 'Anda akan menghapus riwayat pesan Semua Client.';
            deleteTarget = 'clients';
        } else {
            // General "Semua" filter - show options
            swalConfig.title = 'Pilih Data yang Dihapus';
            swalConfig.input = 'radio';
            swalConfig.inputOptions = {
                'all': 'Semua Data',
                'admin': 'Hanya Data Admin',
                'clients': 'Hanya Data Client'
            };
            swalConfig.inputValue = 'all';
            swalConfig.customClass = {
                input: 'text-slate-800',
                popup: 'swal-wide'
            };
            swalConfig.inputValidator = (value) => {
                if (!value) {
                    return 'Anda harus memilih salah satu opsi!'
                }
            };
        }

        Swal.fire(swalConfig).then((result) => {
            if (result.isConfirmed) {
                // If using radio input, use that value, otherwise use the inferred target
                if (result.value && typeof result.value === 'string') {
                    deleteTarget = result.value;
                }
                
                document.getElementById('deleteTarget').value = deleteTarget;
                document.getElementById('deleteAllForm').submit();
            }
        });
    }

    $(document).ready(function() {
        $('#adminMessagesTable').DataTable({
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