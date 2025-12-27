@extends('layouts.app')

@section('title', 'Manajemen Paket')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white">Manajemen Paket</h1>
            <p class="text-slate-400 mt-1">Kelola paket langganan dan limit pesan</p>
        </div>
        <button onclick="showCreatePackageModal()"
            class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Paket
        </button>
    </div>

    <div class="glass rounded-xl p-6">
        <div class="overflow-x-auto">
            <table id="packagesTable" class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-700">
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Nama Paket</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Harga</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Limit Pesan</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Limit Perangkat</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Siklus</th>
                        <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($packages as $package)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3 px-2">
                                <div class="text-white font-medium">{{ $package->name }}</div>
                                <div class="text-xs text-slate-500 mb-1 truncate max-w-xs">{{ $package->description }}</div>
                                <div class="flex flex-wrap gap-1 mb-2">
                                    @if($package->features)
                                        @foreach($package->features as $feature)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium {{ ($feature['supported'] ?? false) ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                                @if($feature['supported'] ?? false)
                                                    <svg class="w-2.5 h-2.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                @else
                                                    <svg class="w-2.5 h-2.5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                                @endif
                                                {{ $feature['name'] }}
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @php
                                        $methods = $package->payment_methods ?? [];
                                    @endphp
                                    @if(in_array('link', $methods))
                                        <div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-[10px] text-blue-400">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            <span>Bank: {{ count($package->bank_accounts ?? []) }} Rekening</span>
                                        </div>
                                    @endif
                                    @if(in_array('qris', $methods))
                                        <div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-purple-500/10 border border-purple-500/20 text-[10px] text-purple-400">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                            <span>QRIS Active</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-2 text-slate-300">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                            <td class="py-3 px-2 text-slate-300">{{ number_format($package->message_limit) }} Pesan</td>
                            <td class="py-3 px-2 text-slate-300">{{ number_format($package->device_limit) }} Perangkat</td>
                            <td class="py-3 px-2">
                                @if($package->billing_cycle === 'yearly')
                                    <span class="px-2 py-1 rounded-full text-xs bg-purple-500/10 text-purple-400 border border-purple-500/20">Tahunan</span>
                                @elseif($package->billing_cycle === 'trial_3_days')
                                    <span class="px-2 py-1 rounded-full text-xs bg-green-500/10 text-green-400 border border-green-500/20">Trial 3 Hari</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-blue-500/10 text-blue-400 border border-blue-500/20">Bulanan</span>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="showEditPackageModal({{ $package->id }}, {{ json_encode($package) }})"
                                        class="p-2 rounded-lg bg-slate-700/50 text-blue-400 hover:bg-blue-500/20 transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Hapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 rounded-lg bg-slate-700/50 text-red-400 hover:bg-red-500/20 transition-colors"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
    </div>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
        <script>
            let editorInstance;

            function initCKEditor(selector) {
                ClassicEditor
                    .create(document.querySelector(selector), {
                        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'],
                    })
                    .then(editor => {
                        editorInstance = editor;
                    })
                    .catch(error => {
                        console.error(error);
                    });
            }
            $(document).ready(function () {
                $('#packagesTable').DataTable({
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        paginate: {
                            next: "Berikutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    dom: '<"flex flex-wrap items-center justify-between gap-4 mb-4"lf>rtip',
                });
            });

            function showCreatePackageModal() {
                Swal.fire({
                    title: '<span class="text-white">Tambah Paket Baru</span>',
                    background: '#1e293b',
                    html: `
                                <form id="createPackageForm" action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data" class="text-left space-y-4" x-data="{ methods: ['link'], features: [], banks: [] }">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Nama Paket</label>
                                        <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Deskripsi Singkat</label>
                                        <textarea name="description" rows="1" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500"></textarea>
                                    </div>

                                    <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-700/50">
                                        <div class="flex items-center justify-between mb-3">
                                            <label class="text-sm font-medium text-slate-300">Daftar Layanan/Fitur</label>
                                            <button type="button" @click="features.push({ name: '', supported: true })" class="text-primary-400 hover:text-primary-300 text-xs font-bold flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                                Tambah
                                            </button>
                                        </div>
                                        <div class="space-y-2 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                                            <template x-for="(feature, index) in features" :key="index">
                                                <div class="flex items-center gap-2 group">
                                                    <div class="flex-1 relative">
                                                        <input type="text" :name="'features['+index+'][name]'" x-model="feature.name" placeholder="Nama layanan..." required 
                                                            class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                        <div class="absolute left-2.5 top-1/2 -translate-y-1/2">
                                                            <input type="checkbox" :name="'features['+index+'][supported]'" x-model="feature.supported" value="1"
                                                                class="w-4 h-4 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                                        </div>
                                                    </div>
                                                    <button type="button" @click="features.splice(index, 1)" class="p-1.5 text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </template>
                                            <div x-show="features.length === 0" class="text-center py-4 border-2 border-dashed border-slate-700 rounded-lg text-slate-600 text-xs italic">
                                                Belum ada fitur ditambahkan
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Harga (Rp)</label>
                                            <input type="number" name="price" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Limit Pesan</label>
                                            <input type="number" name="message_limit" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Limit Perangkat</label>
                                            <input type="number" name="device_limit" required min="1" value="1" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Siklus Penagihan</label>
                                            <select name="billing_cycle" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                <option value="monthly">Bulanan</option>
                                                <option value="yearly">Tahunan</option>
                                                <option value="trial_3_days">Trial 3 Hari</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-2">Metode Pembayaran</label>
                                        <div class="flex flex-wrap gap-4 mb-3">
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="checkbox" name="payment_methods[]" value="link" x-model="methods" class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                        </div>
                                        <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Transfer Bank</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="checkbox" name="payment_methods[]" value="qris" x-model="methods" class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                        </div>
                                        <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Gambar QRIS</span>
                                    </label>
                                </div>

                                <div x-show="methods.includes('link')" class="space-y-3 mb-4" x-transition>
                                    <div class="flex items-center justify-between">
                                        <label class="block text-sm font-medium text-slate-300">Daftar Rekening Bank</label>
                                        <button type="button" @click="banks.push({ name: '', number: '' })" class="text-primary-400 hover:text-primary-300 text-xs font-bold flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                            Tambah Bank
                                        </button>
                                    </div>
                                    <div class="space-y-2 max-h-40 overflow-y-auto pr-1 custom-scrollbar">
                                        <template x-for="(bank, index) in banks" :key="index">
                                            <div class="flex items-center gap-2 group">
                                                <input type="text" :name="'bank_accounts['+index+'][name]'" x-model="bank.name" placeholder="Nama Bank" required 
                                                    class="flex-1 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                <input type="text" :name="'bank_accounts['+index+'][number]'" x-model="bank.number" placeholder="No. Rekening" required 
                                                    class="flex-1 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                <button type="button" @click="banks.splice(index, 1)" class="p-1.5 text-slate-500 hover:text-red-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                        </template>
                                        <div x-show="banks.length === 0" class="text-center py-4 border-2 border-dashed border-slate-700 rounded-lg text-slate-600 text-xs italic">
                                            Belum ada rekening ditambahkan
                                        </div>
                                    </div>
                                </div>

                                <div x-show="methods.includes('qris')" x-cloak x-transition>
                                    <label class="block text-sm font-medium text-slate-300 mb-1">Upload QRIS (Max 1Mb)</label>
                                    <input type="file" name="qris_image" accept="image/png,image/jpeg,image/jpg" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-700 file:text-slate-300 hover:file:bg-slate-600">
                                </div>
                                    </div>
                                </form>
                            `,
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('createPackageForm').submit();
                    }
                });
            }

            function showEditPackageModal(id, package) {
                const currentFeatures = package.features || [];
                const currentBanks = package.bank_accounts || [];
                const currentMethods = package.payment_methods || [];
                Swal.fire({
                    title: '<span class="text-white">Edit Paket</span>',
                    background: '#1e293b',
                    html: `
                                <form id="editPackageForm" action="/admin/packages/${id}" method="POST" enctype="multipart/form-data" class="text-left space-y-4" 
                                    x-data="{ methods: ${JSON.stringify(currentMethods).replace(/"/g, '&quot;')}, features: ${JSON.stringify(currentFeatures).replace(/"/g, '&quot;')}, banks: ${JSON.stringify(currentBanks).replace(/"/g, '&quot;')} }">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Nama Paket</label>
                                        <input type="text" name="name" value="${package.name}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Deskripsi Singkat</label>
                                        <textarea name="description" rows="1" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">${package.description || ''}</textarea>
                                    </div>

                                    <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-700/50">
                                        <div class="flex items-center justify-between mb-3">
                                            <label class="text-sm font-medium text-slate-300">Daftar Layanan/Fitur</label>
                                            <button type="button" @click="features.push({ name: '', supported: true })" class="text-primary-400 hover:text-primary-300 text-xs font-bold flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                                Tambah
                                            </button>
                                        </div>
                                        <div class="space-y-2 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                                            <template x-for="(feature, index) in features" :key="index">
                                                <div class="flex items-center gap-2 group">
                                                    <div class="flex-1 relative">
                                                        <input type="text" :name="'features['+index+'][name]'" x-model="feature.name" placeholder="Nama layanan..." required 
                                                            class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                        <div class="absolute left-2.5 top-1/2 -translate-y-1/2">
                                                            <input type="checkbox" :name="'features['+index+'][supported]'" x-model="feature.supported" :checked="feature.supported" value="1"
                                                                class="w-4 h-4 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                                        </div>
                                                    </div>
                                                    <button type="button" @click="features.splice(index, 1)" class="p-1.5 text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </template>
                                            <div x-show="features.length === 0" class="text-center py-4 border-2 border-dashed border-slate-700 rounded-lg text-slate-600 text-xs italic">
                                                Belum ada fitur ditambahkan
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Harga (Rp)</label>
                                            <input type="number" name="price" value="${package.price}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Limit Pesan</label>
                                            <input type="number" name="message_limit" value="${package.message_limit}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Limit Perangkat</label>
                                            <input type="number" name="device_limit" value="${package.device_limit || 1}" required min="1" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Siklus Penagihan</label>
                                            <select name="billing_cycle" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                <option value="monthly" ${package.billing_cycle === 'monthly' ? 'selected' : ''}>Bulanan</option>
                                                <option value="yearly" ${package.billing_cycle === 'yearly' ? 'selected' : ''}>Tahunan</option>
                                                <option value="trial_3_days" ${package.billing_cycle === 'trial_3_days' ? 'selected' : ''}>Trial 3 Hari</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-2">Metode Pembayaran</label>
                                        <div class="flex flex-wrap gap-4 mb-3">
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="checkbox" name="payment_methods[]" value="link" x-model="methods" class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                        </div>
                                        <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Transfer Bank</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="checkbox" name="payment_methods[]" value="qris" x-model="methods" class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-primary-500 focus:ring-primary-500 focus:ring-offset-slate-800">
                                        </div>
                                        <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Gambar QRIS</span>
                                    </label>
                                </div>

                                <div x-show="methods.includes('link')" class="space-y-3 mb-4" x-transition>
                                    <div class="flex items-center justify-between">
                                        <label class="block text-sm font-medium text-slate-300">Daftar Rekening Bank</label>
                                        <button type="button" @click="banks.push({ name: '', number: '' })" class="text-primary-400 hover:text-primary-300 text-xs font-bold flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                            Tambah Bank
                                        </button>
                                    </div>
                                    <div class="space-y-2 max-h-40 overflow-y-auto pr-1 custom-scrollbar">
                                        <template x-for="(bank, index) in banks" :key="index">
                                            <div class="flex items-center gap-2 group">
                                                <input type="text" :name="'bank_accounts['+index+'][name]'" x-model="bank.name" placeholder="Nama Bank" required 
                                                    class="flex-1 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                <input type="text" :name="'bank_accounts['+index+'][number]'" x-model="bank.number" placeholder="No. Rekening" required 
                                                    class="flex-1 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-600 text-xs text-white focus:outline-none focus:border-primary-500">
                                                <button type="button" @click="banks.splice(index, 1)" class="p-1.5 text-slate-500 hover:text-red-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                        </template>
                                        <div x-show="banks.length === 0" class="text-center py-4 border-2 border-dashed border-slate-700 rounded-lg text-slate-600 text-xs italic">
                                            Belum ada rekening ditambahkan
                                        </div>
                                    </div>
                                </div>

                                <div x-show="methods.includes('qris')" x-cloak x-transition>
                                    <label class="block text-sm font-medium text-slate-300 mb-1">Upload QRIS Baru (Max 1Mb)</label>
                                    <input type="file" name="qris_image" accept="image/png,image/jpeg,image/jpg" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-700 file:text-slate-300 hover:file:bg-slate-600">
                                    ${package.qris_image ? `
                                        <div class="mt-2">
                                            <p class="text-xs text-slate-500 mb-2">QRIS Edit saat ini:</p>
                                            <img src="${package.qris_image.startsWith('data:image') ? package.qris_image : '/storage/' + package.qris_image}" class="h-20 w-auto rounded border border-slate-700">
                                        </div>` : ''}
                                </div>
        </div>
                                    </div>
                                </form>
                            `,
                    showCancelButton: true,
                    confirmButtonText: 'Perbarui',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('editPackageForm').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection