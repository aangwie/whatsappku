@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Pengaturan Akun</h1>
        <p class="text-slate-400 mt-1">Kelola profil dan keamanan akun Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Profile Settings -->
        <div class="glass rounded-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-6">Profil</h2>

            <form action="{{ route('client.settings.profile') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <input type="email" id="email" value="{{ $user->email }}" disabled
                        class="w-full px-4 py-3 rounded-lg bg-slate-700/50 border border-slate-600 text-slate-400 cursor-not-allowed">
                    <p class="mt-1 text-sm text-slate-500">Email tidak dapat diubah</p>
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-slate-300 mb-2">Nomor Telepon</label>
                    <input type="text" id="phone_number" name="phone_number"
                        value="{{ old('phone_number', $user->phone_number) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="+628123456789">
                    @error('phone_number')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Simpan Profil
                </button>
            </form>
        </div>

        <!-- Password Settings -->
        <div class="glass rounded-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-6">Ubah Kata Sandi</h2>

            <form action="{{ route('client.settings.password') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi Saat
                        Ini</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="••••••••">
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="••••••••">
                    <p class="mt-1 text-sm text-slate-500">Minimal 8 karakter</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Kata
                        Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white font-medium transition-colors">
                    Ubah Kata Sandi
                </button>
            </form>
        </div>
    </div>

    <!-- API Key Section -->
    <div class="mt-8 glass rounded-xl p-6">
        <h2 class="text-xl font-semibold text-white mb-4">API Key Anda</h2>
        <div class="flex items-center gap-4 flex-wrap">
            <code
                class="flex-1 min-w-0 px-4 py-3 rounded-lg bg-slate-800 text-slate-300 text-sm overflow-x-auto">{{ $user->api_key }}</code>
            <button onclick="copyToClipboard('{{ $user->api_key }}')"
                class="px-4 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-medium transition-colors whitespace-nowrap flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Salin
            </button>
        </div>
        <p class="text-sm text-slate-500 mt-3">Gunakan key ini untuk mengautentikasi permintaan API. Hubungi admin jika
            perlu membuat ulang API key.</p>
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