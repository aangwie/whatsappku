@extends('layouts.app')

@section('title', 'Grup Kontak')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white">Grup Kontak</h1>
            <p class="text-slate-400 mt-1">Kelola kategori untuk kontak Anda</p>
        </div>
        <button onclick="showCreateGroupModal()"
            class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2 w-full sm:w-auto">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Grup
        </button>
    </div>

    <div class="glass rounded-xl p-6">
        <div class="overflow-x-auto">
            <table id="groupsTable" class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-700">
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Nama Grup</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Jumlah Kontak</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Dibuat Pada</th>
                        <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($groups as $group)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3 px-2 text-white font-medium">{{ $group->name }}</td>
                            <td class="py-3 px-2 text-slate-300">
                                <span class="px-2 py-1 rounded-full bg-slate-700 text-xs">{{ $group->contacts_count }}
                                    Kontak</span>
                            </td>
                            <td class="py-3 px-2 text-slate-400">{{ $group->created_at->format('d/m/Y') }}</td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="showEditGroupModal({{ $group->id }}, '{{ $group->name }}')"
                                        class="p-2 rounded-lg bg-slate-700/50 text-blue-400 hover:bg-blue-500/20 transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('contact-groups.destroy', $group->id) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Hapus grup ini? Kontak di dalamnya tidak akan dihapus tetapi akan kehilangan keterkaitan grup.')">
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
                $('#groupsTable').DataTable({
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

            function showCreateGroupModal() {
                Swal.fire({
                    title: '<span class="text-white">Tambah Grup Baru</span>',
                    background: '#1e293b',
                    html: `
                            <form id="createGroupForm" action="{{ route('contact-groups.store') }}" method="POST">
                                @csrf
                                <div class="text-left">
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Grup</label>
                                    <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                </div>
                            </form>
                        `,
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('createGroupForm').submit();
                    }
                });
            }

            function showEditGroupModal(id, name) {
                Swal.fire({
                    title: '<span class="text-white">Edit Grup</span>',
                    background: '#1e293b',
                    html: `
                            <form id="editGroupForm" action="/contact-groups/${id}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="text-left">
                                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Grup</label>
                                    <input type="text" name="name" value="${name}" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500">
                                </div>
                            </form>
                        `,
                    showCancelButton: true,
                    confirmButtonText: 'Perbarui',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('editGroupForm').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection