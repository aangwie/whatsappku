@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Pengaturan Sistem</h2>
                <p class="text-slate-400 mt-1">Konfigurasi URL Gateway dan pengaturan lainnya</p>
            </div>
        </div>

        <!-- Settings Card -->
        <div class="glass rounded-2xl p-6 border border-slate-700/50">
            @if(session('success'))
                <div
                    class="mb-6 p-4 rounded-lg bg-primary-600/20 border border-primary-500/30 text-primary-300 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-600/20 border border-red-500/30 text-red-300 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-white border-b border-slate-700 pb-2">WhatsApp Gateway</h3>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="gateway_url" class="block text-sm font-medium text-slate-300 mb-2">URL
                                Gateway</label>
                            <input type="url" id="gateway_url" name="gateway_url"
                                value="{{ old('gateway_url', $gatewayUrl) }}"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="http://localhost:3123 atau https://gateway.domain.com">
                            <p class="mt-2 text-sm text-slate-500">
                                Masukkan URL tempat service Gateway berjalan. <br>
                                - Gunakan <code>http://localhost:3123</code> untuk Localhost / VPS.<br>
                                - Gunakan <code>https://subdomain.domain.com</code> untuk Shared Hosting.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700">
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-primary-500 to-primary-600 text-white font-medium hover:from-primary-600 hover:to-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-slate-900 transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection