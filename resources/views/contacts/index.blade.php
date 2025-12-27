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
        </script>
    @endpush
@endsection