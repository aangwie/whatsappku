@extends('layouts.app')

@section('title', 'Daftar Kontak')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white">Daftar Kontak</h1>
            <p class="text-slate-400 mt-1">Kelola kontak WhatsApp Anda</p>
        </div>
        <button onclick="showCreateContactModal()"
            class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kontak
        </button>
        <button onclick="showImportContactModal()"
            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            Impor dari Excel
        </button>
    </div>

    <div class="glass rounded-xl p-6">
        <div class="mb-6 flex flex-wrap items-center gap-4">
            <form action="{{ route('contacts.index') }}" method="GET" class="flex items-center gap-2">
                <select name="group_id" onchange="this.form.submit()"
                    class="px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white text-sm focus:outline-none focus:border-primary-500">
                    <option value="">Semua Grup</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
                @if(request('group_id'))
                    <a href="{{ route('contacts.index') }}" class="text-sm text-slate-400 hover:text-white underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table id="contactsTable" class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-700">
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Nama</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Nomor WhatsApp</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Grup</th>
                        <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($contacts as $contact)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3 px-2 text-white font-medium">{{ $contact->name }}</td>
                            <td class="py-3 px-2 text-slate-300">{{ $contact->phone_number }}</td>
                            <td class="py-3 px-2">
                                @if($contact->group)
                                    <span
                                        class="px-2 py-1 rounded-full bg-primary-500/10 text-primary-400 text-xs border border-primary-500/20">{{ $contact->group->name }}</span>
                                @else
                                    <span class="text-slate-500 text-xs">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        onclick="showEditContactModal({{ $contact->id }}, '{{ $contact->name }}', '{{ $contact->phone_number }}', '{{ $contact->contact_group_id }}')"
                                        class="p-2 rounded-lg bg-slate-700/50 text-blue-400 hover:bg-blue-500/20 transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus kontak ini?')">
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
        <script>
            $(document).ready(function () {
                $('#contactsTable').DataTable({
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

            function showCreateContactModal() {
                Swal.fire({
                    title: '<span class="text-white">Tambah Kontak Baru</span>',
                    background: '#1e293b',
                    html: `
                                            <form id="createContactForm" action="{{ route('contacts.store') }}" method="POST" class="text-left space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Nama</label>
                                                    <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Nomor WhatsApp</label>
                                                    <input type="text" name="phone_number" placeholder="628xxx atau 08xxx" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Grup (Opsional)</label>
                                                    <select name="contact_group_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                        <option value="">Tanpa Grup</option>
                                                        @foreach($groups as $group)
                                                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        `,
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('createContactForm').submit();
                    }
                });
            }

            function showEditContactModal(id, name, phone, groupId) {
                Swal.fire({
                    title: '<span class="text-white">Edit Kontak</span>',
                    background: '#1e293b',
                    html: `
                                            <form id="editContactForm" action="/contacts/${id}" method="POST" class="text-left space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Nama</label>
                                                    <input type="text" name="name" value="${name}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Nomor WhatsApp</label>
                                                    <input type="text" name="phone_number" value="${phone}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Grup (Opsional)</label>
                                                    <select name="contact_group_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                        <option value="">Tanpa Grup</option>
                                                        @foreach($groups as $group)
                                                            <option value="{{ $group->id }}" \${groupId == {{ $group->id }} ? 'selected' : '' }>{{ $group->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        `,
                    showCancelButton: true,
                    confirmButtonText: 'Perbarui',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('editContactForm').submit();
                    }
                });
            }

            function showImportContactModal() {
                Swal.fire({
                    title: '<span class="text-white">Impor Kontak dari Excel</span>',
                    background: '#1e293b',
                    html: `
                                <div class="text-left space-y-4">
                                    <p class="text-sm text-slate-400">Silakan unduh template Excel terlebih dahulu untuk memastikan format data yang benar.</p>
                                    <a href="{{ route('contacts.template') }}" class="inline-flex items-center gap-2 text-primary-400 hover:text-primary-300 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Unduh Template Excel
                                    </a>

                                    <form id="importContactForm" enctype="multipart/form-data" class="space-y-4 pt-2">
                                        @csrf
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Pilih File Excel</label>
                                            <input type="file" name="file" id="importFile" accept=".xlsx,.xls,.csv" required 
                                                class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500 file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-500/10 file:text-primary-400 hover:file:bg-primary-500/20">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Pilih Grup (Opsional)</label>
                                            <select name="contact_group_id" id="importGroupId" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                                <option value="">Auto (Gunakan grup dari Excel)</option>
                                                @foreach($groups as $group)
                                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                @endforeach
                                            </select>
                                            <p class="text-[10px] text-slate-500 mt-1">*Jika grup dipilih, semua kontak akan masuk ke grup tersebut.</p>
                                        </div>
                                    </form>

                                    <div id="importProgressWrapper" class="hidden space-y-2">
                                        <div class="flex justify-between text-xs text-slate-400">
                                            <span>Memproses data...</span>
                                            <span id="importProgressPercent">0%</span>
                                        </div>
                                        <div class="w-full bg-slate-700 rounded-full h-2">
                                            <div id="importProgressBar" class="bg-primary-500 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>
                            `,
                    showCancelButton: true,
                    confirmButtonText: 'Mulai Impor',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#10b981',
                    preConfirm: () => {
                        const fileInput = document.getElementById('importFile');
                        if (!fileInput.files.length) {
                            Swal.showValidationMessage('Silakan pilih file terlebih dahulu');
                            return false;
                        }
                        return true;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        handleImportSetup();
                    }
                });
            }

            function handleImportSetup() {
                const form = document.getElementById('importContactForm');
                const formData = new FormData(form);
                const progressWrapper = document.getElementById('importProgressWrapper');
                const progressBar = document.getElementById('importProgressBar');
                const progressPercent = document.getElementById('importProgressPercent');

                progressWrapper.classList.remove('hidden');

                let progress = 0;
                const interval = setInterval(() => {
                    if (progress < 90) {
                        progress += Math.random() * 10;
                        if (progress > 90) progress = 90;
                        updateProgress(progress);
                    }
                }, 500);

                function updateProgress(val) {
                    val = Math.round(val);
                    progressBar.style.width = val + '%';
                    progressPercent.innerText = val + '%';
                }

                $.ajax({
                    url: "{{ route('contacts.import') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        clearInterval(interval);
                        updateProgress(100);

                        setTimeout(() => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                background: '#1e293b',
                                color: '#fff'
                            }).then(() => {
                                window.location.reload();
                            });
                        }, 500);
                    },
                    error: function (xhr) {
                        clearInterval(interval);
                        let msg = 'Terjadi kesalahan saat mengimpor data.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: msg,
                            background: '#1e293b',
                            color: '#fff'
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection