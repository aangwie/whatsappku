@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
    <div class="mb-8">
        <a href="{{ route('client.devices.index') }}"
            class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Perangkat
        </a>
        <h1 class="text-3xl font-bold text-white">Tambah Perangkat Baru</h1>
        <p class="text-slate-400 mt-1">Buat perangkat baru untuk dihubungkan dengan WhatsApp</p>
    </div>

    <div class="max-w-xl">
        <div class="glass rounded-xl p-8">
            <form action="{{ route('client.devices.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Perangkat</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="contoh: HP Saya, WhatsApp Kantor">
                    <p class="mt-1 text-sm text-slate-500">Beri nama yang mudah dikenali untuk perangkat Anda</p>
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="webhook_url" class="block text-sm font-medium text-slate-300 mb-2">Webhook URL
                        (Opsional)</label>
                    <input type="url" id="webhook_url" name="webhook_url" value="{{ old('webhook_url') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="https://your-website.com/webhook">
                    <p class="mt-1 text-sm text-slate-500">URL untuk menerima notifikasi pesan masuk secara realtime</p>
                    @error('webhook_url')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Buat Perangkat
                </button>
            </form>
        </div>

        <div class="mt-6 p-4 rounded-lg bg-blue-500/10 border border-blue-500/20">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="text-sm text-blue-300 font-medium">Langkah selanjutnya?</p>
                    <p class="text-sm text-slate-400 mt-1">Setelah membuat perangkat, Anda akan ditampilkan QR code. Scan
                        dengan aplikasi WhatsApp di HP untuk menghubungkan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection