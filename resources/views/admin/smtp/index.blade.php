@extends('layouts.app')

@section('title', 'Pengaturan SMTP')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Pengaturan SMTP</h1>
        <p class="text-slate-400 mt-1">Konfigurasi email server untuk fitur reset password</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- SMTP Configuration -->
        <div class="lg:col-span-2">
            <div class="glass rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-6">Konfigurasi SMTP</h2>

                <form action="{{ route('admin.smtp.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="mail_host" class="block text-sm font-medium text-slate-300 mb-2">SMTP Host</label>
                            <input type="text" id="mail_host" name="mail_host"
                                value="{{ old('mail_host', $smtp->mail_host) }}" required
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="smtp.gmail.com">
                            @error('mail_host')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="mail_port" class="block text-sm font-medium text-slate-300 mb-2">Port</label>
                            <input type="number" id="mail_port" name="mail_port"
                                value="{{ old('mail_port', $smtp->mail_port ?? 587) }}" required
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="587">
                            @error('mail_port')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="mail_username"
                                class="block text-sm font-medium text-slate-300 mb-2">Username</label>
                            <input type="text" id="mail_username" name="mail_username"
                                value="{{ old('mail_username', $smtp->mail_username) }}" required
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="email@gmail.com">
                            @error('mail_username')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="mail_password"
                                class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                            <input type="password" id="mail_password" name="mail_password"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="{{ $smtp->mail_password ? '••••••••' : 'App Password' }}">
                            @if($smtp->mail_password)
                                <p class="mt-1 text-sm text-slate-500">Kosongkan jika tidak ingin mengubah password</p>
                            @endif
                            @error('mail_password')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="mail_encryption" class="block text-sm font-medium text-slate-300 mb-2">Enkripsi</label>
                        <select id="mail_encryption" name="mail_encryption" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                            <option value="tls" {{ old('mail_encryption', $smtp->mail_encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ old('mail_encryption', $smtp->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="none" {{ old('mail_encryption', $smtp->mail_encryption) === 'none' ? 'selected' : '' }}>Tanpa Enkripsi</option>
                        </select>
                        @error('mail_encryption')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="mail_from_address" class="block text-sm font-medium text-slate-300 mb-2">Alamat
                                Email Pengirim</label>
                            <input type="email" id="mail_from_address" name="mail_from_address"
                                value="{{ old('mail_from_address', $smtp->mail_from_address) }}" required
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="noreply@domain.com">
                            @error('mail_from_address')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="mail_from_name" class="block text-sm font-medium text-slate-300 mb-2">Nama
                                Pengirim</label>
                            <input type="text" id="mail_from_name" name="mail_from_name"
                                value="{{ old('mail_from_name', $smtp->mail_from_name) }}" required
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="WhatsAppKu">
                            @error('mail_from_name')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $smtp->is_active) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-slate-600 bg-slate-800 text-primary-500 focus:ring-primary-500 focus:ring-offset-0">
                        <label for="is_active" class="text-sm font-medium text-slate-300">Aktifkan SMTP</label>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                        Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Test Email -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Uji Koneksi</h3>
                <form action="{{ route('admin.smtp.test') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="test_email" class="block text-sm font-medium text-slate-300 mb-2">Email Tujuan</label>
                        <input type="email" id="test_email" name="test_email" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                            placeholder="test@email.com">
                        @error('test_email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium transition-colors">
                        Kirim Email Uji
                    </button>
                </form>
            </div>

            <!-- Info -->
            <div class="p-4 rounded-lg bg-blue-500/10 border border-blue-500/20">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm text-blue-300 font-medium">Menggunakan Gmail?</p>
                        <p class="text-sm text-slate-400 mt-1">Gunakan App Password, bukan password akun Gmail Anda.
                            Aktifkan 2FA terlebih dahulu.</p>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Status</h3>
                <div class="flex items-center gap-2">
                    @if($smtp->is_active && $smtp->mail_host)
                        <span class="w-3 h-3 bg-primary-400 rounded-full animate-pulse"></span>
                        <span class="text-primary-400 font-medium">SMTP Aktif</span>
                    @else
                        <span class="w-3 h-3 bg-slate-400 rounded-full"></span>
                        <span class="text-slate-400 font-medium">SMTP Tidak Aktif</span>
                    @endif
                </div>
                @if($smtp->mail_host)
                    <p class="text-sm text-slate-500 mt-2">{{ $smtp->mail_host }}:{{ $smtp->mail_port }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection