@extends('layouts.app')

@section('title', 'Edit Klien')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.clients.index') }}"
            class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Klien
        </a>
        <h1 class="text-3xl font-bold text-white">Edit Klien</h1>
        <p class="text-slate-400 mt-1">Perbarui informasi dan pengaturan klien</p>
    </div>

    <div class="max-w-2xl">
        <div class="glass rounded-xl p-8">
            <form action="{{ route('admin.clients.update', $client) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Kata Sandi Baru (kosongkan
                        jika tidak diubah)</label>
                    <input type="password" id="password" name="password"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="••••••••">
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-slate-300 mb-2">Nomor Telepon</label>
                    <input type="text" id="phone_number" name="phone_number"
                        value="{{ old('phone_number', $client->phone_number) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="+628123456789">
                    @error('phone_number')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-3">Status Batas Perangkat</label>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="is_device_active" value="1" {{ old('is_device_active', $client->is_device_active) ? 'checked' : '' }}
                                class="w-5 h-5 border-slate-600 bg-slate-800 text-primary-500 focus:ring-primary-500 focus:ring-offset-0">
                            <span class="text-slate-300 group-hover:text-white transition-colors">Aktif</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="is_device_active" value="0" {{ !old('is_device_active', $client->is_device_active) ? 'checked' : '' }}
                                class="w-5 h-5 border-slate-600 bg-slate-800 text-primary-500 focus:ring-primary-500 focus:ring-offset-0">
                            <span class="text-slate-300 group-hover:text-white transition-colors">Tidak Aktif</span>
                        </label>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Jika tidak aktif, klien tidak dapat menambahkan perangkat baru
                        meskipun limit masih tersedia.</p>
                </div>

                <div>
                    <label for="device_limit" class="block text-sm font-medium text-slate-300 mb-2">Batas Perangkat</label>
                    <input type="number" id="device_limit" name="device_limit"
                        value="{{ old('device_limit', $client->device_limit) }}" required min="1" max="100"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                    <p class="mt-1 text-sm text-slate-500">Penggunaan saat ini: {{ $client->devices()->count() }} perangkat
                    </p>
                    @error('device_limit')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $client->is_active) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-slate-600 bg-slate-800 text-primary-500 focus:ring-primary-500 focus:ring-offset-0">
                        <span class="text-sm font-medium text-slate-300">Akun Aktif</span>
                    </label>
                    <p class="mt-1 text-sm text-slate-500 ml-8">Akun nonaktif tidak dapat login atau menggunakan API</p>
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button type="submit"
                        class="px-6 py-3 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                        Perbarui Klien
                    </button>
                    <a href="{{ route('admin.clients.index') }}"
                        class="px-6 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white font-medium transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- API Key Section -->
        <div class="mt-6 glass rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-4">API Key</h3>
            <div class="flex items-center gap-4">
                <code
                    class="flex-1 px-4 py-3 rounded-lg bg-slate-800 text-slate-300 text-sm overflow-x-auto">{{ $client->api_key }}</code>
                <form action="{{ route('admin.clients.regenerate-api-key', $client) }}" method="POST"
                    onsubmit="return confirm('Buat API key baru? Key lama akan berhenti bekerja segera.');">
                    @csrf
                    <button type="submit"
                        class="px-4 py-3 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white font-medium transition-colors whitespace-nowrap">
                        Buat Ulang Key
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection