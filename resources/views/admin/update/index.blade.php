@extends('layouts.app')

@section('title', 'Update Aplikasi')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Update Aplikasi</h1>
        <p class="text-slate-400 mt-1">Kelola pembaruan aplikasi dari GitHub</p>
    </div>

    <!-- Configuration -->
    <div class="glass rounded-xl p-8 mb-8">
        <h2 class="text-xl font-semibold text-white mb-6">Konfigurasi Repository</h2>
        <form action="{{ route('admin.update.settings') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Repository (User/Repo)</label>
                <input type="text" name="github_repo" value="{{ old('github_repo', $repo) }}" required
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 transition-colors"
                    placeholder="contoh: username/proyek-whatsapp">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Personal Access Token (GitHub)</label>
                <input type="password" name="github_token" value="{{ old('github_token') }}"
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 transition-colors"
                    placeholder="{{ $maskedToken ? 'Token tersimpan (biarkan kosong jika tidak ingin mengubah)' : 'Masukkan token...' }}">
                <p class="mt-1 text-xs text-slate-500">Token dibutuhkan jika repository bersifat Private.</p>
            </div>
            <button type="submit"
                class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-colors">
                Simpan Pengaturan
            </button>
        </form>
    </div>

    <!-- Update Actions -->
    <div class="glass rounded-xl p-8">
        <h2 class="text-xl font-semibold text-white mb-6">Status Pembaruan</h2>

        <div id="update-status-area" class="mb-6 hidden">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="p-4 rounded-lg bg-slate-800 border border-slate-700">
                    <p class="text-xs text-slate-400 mb-1">Versi Saat Ini</p>
                    <p class="text-lg font-mono text-white" id="current-version">-</p>
                </div>
                <div class="p-4 rounded-lg bg-slate-800 border border-slate-700">
                    <p class="text-xs text-slate-400 mb-1">Versi Terbaru</p>
                    <p class="text-lg font-mono text-white" id="remote-version">-</p>
                </div>
            </div>
            <p class="text-lg text-white mb-4" id="status-message"></p>
        </div>

        <div class="flex flex-wrap gap-4">
            <button id="btn-check"
                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Cek Pembaruan
            </button>
            <button id="btn-clear-config"
                class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Hapus Cache Config
            </button>
            <button id="btn-clear-cache"
                class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus Cache Aplikasi
            </button>
            <button id="btn-update"
                class="hidden px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                Lakukan Update
            </button>
            <button id="btn-init"
                class="hidden px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Inisialisasi Ulang (Force)
            </button>
        </div>

        <div id="update-console"
            class="mt-6 p-4 bg-black/50 rounded-lg font-mono text-sm text-green-400 hidden overflow-x-auto whitespace-pre-wrap">
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#btn-check').click(function () {
                    const btn = $(this);
                    btn.prop('disabled', true).addClass('opacity-50').text('Memeriksa...');
                    $('#update-console').addClass('hidden').empty();
                    $('#btn-init').addClass('hidden');

                    $.ajax({
                        url: "{{ route('admin.update.check') }}",
                        method: 'POST',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            btn.prop('disabled', false).removeClass('opacity-50').html('<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Cek Pembaruan');

                            $('#update-status-area').removeClass('hidden');

                            if (res.git_missing) {
                                $('#current-version').text('Tidak terdeteksi');
                                $('#remote-version').text('?');
                                $('#status-message').html('<span class="text-red-400">' + res.message + '</span>');
                                $('#btn-init').removeClass('hidden');
                                $('#btn-update').addClass('hidden');
                            } else {
                                $('#current-version').text(res.current_version);
                                $('#remote-version').text(res.remote_version);
                                $('#status-message').text(res.message);

                                if (res.available) {
                                    $('#btn-update').removeClass('hidden');
                                } else {
                                    $('#btn-update').addClass('hidden');
                                }
                            }
                        },
                        error: function (xhr) {
                            btn.prop('disabled', false).removeClass('opacity-50').text('Cek Pembaruan');
                            alert('Error: ' + (xhr.responseJSON?.error || 'Gagal mengecek update'));
                        }
                    });
                });

                $('#btn-clear-config').click(function () {
                    performAction("{{ route('admin.update.clear-config') }}", $(this), 'Hapus Cache Config');
                });

                $('#btn-clear-cache').click(function () {
                    performAction("{{ route('admin.update.clear-cache') }}", $(this), 'Hapus Cache Aplikasi');
                });

                function performAction(url, btn, originalText) {
                    btn.prop('disabled', true).addClass('opacity-50').text('Processing...');
                    $('#update-console').addClass('hidden').empty();

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            btn.prop('disabled', false).removeClass('opacity-50').text(originalText);
                            alert(res.message);
                        },
                        error: function (xhr) {
                            btn.prop('disabled', false).removeClass('opacity-50').text(originalText);
                            alert('Error: ' + (xhr.responseJSON?.error || 'Proses Gagal'));
                        }
                    });
                }

                $('#btn-update').click(function () {
                    if (!confirm('Apakah Anda yakin ingin melakukan update? Aplikasi mungkin akan restart.')) return;
                    performUpdate("{{ route('admin.update.do') }}", $(this));
                });

                $('#btn-init').click(function () {
                    if (!confirm('PERINGATAN: Aksi ini akan menghapus semua perubahan lokal dan memaksa sinkronisasi dengan GitHub. Lanjutkan?')) return;
                    performUpdate("{{ route('admin.update.init') }}", $(this));
                });

                function performUpdate(url, btn) {
                    const originalText = btn.text();
                    btn.prop('disabled', true).addClass('opacity-50').text('Processing...');
                    $('#update-console').removeClass('hidden').text('Memulai proses...');

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            $('#update-console').text(res.message);
                            btn.text('Selesai');
                            alert('Proses Berhasil!');
                            setTimeout(() => location.reload(), 2000);
                        },
                        error: function (xhr) {
                            btn.prop('disabled', false).removeClass('opacity-50').text(originalText);
                            $('#update-console').removeClass('hidden').text('ERROR: ' + (xhr.responseJSON?.error || 'Proses Gagal'));
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection