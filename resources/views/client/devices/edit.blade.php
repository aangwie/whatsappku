@extends('layouts.app')

@section('title', 'Edit Perangkat')

@section('content')
    <div class="mb-8">
        <a href="{{ route('client.devices.index') }}"
            class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Perangkat
        </a>
        <h1 class="text-3xl font-bold text-white">Edit Perangkat</h1>
        <p class="text-slate-400 mt-1">Sesuaikan pengaturan perangkat {{ $device->name }}</p>
    </div>

    <div class="max-w-xl">
        <div class="glass rounded-xl p-8">
            <form action="{{ route('client.devices.update', $device) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Perangkat</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $device->name) }}" required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="contoh: HP Saya, WhatsApp Kantor">
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="webhook_type" class="block text-sm font-medium text-slate-300 mb-2">Tipe Webhook</label>
                    <select id="webhook_type" name="webhook_type"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        onchange="toggleWebhookFields()">
                        <option value="none" {{ old('webhook_type', $device->webhook_type) == 'none' ? 'selected' : '' }}>
                            Nonaktif</option>
                        <option value="url" {{ old('webhook_type', $device->webhook_type) == 'url' ? 'selected' : '' }}>
                            Webhook URL (Push)</option>
                        <option value="gemini" {{ old('webhook_type', $device->webhook_type) == 'gemini' ? 'selected' : '' }}>
                            Gemini AI (Auto-Reply)</option>
                    </select>
                </div>

                <div id="url_fields" class="{{ old('webhook_type', $device->webhook_type) == 'url' ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <label for="webhook_url" class="block text-sm font-medium text-slate-300">Webhook URL</label>
                        @if ($device->webhook_url)
                            <button type="button"
                                onclick="testWebhook('{{ route('client.devices.test-webhook', $device) }}', this)"
                                class="text-xs text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                </svg>
                                Test Webhook
                            </button>
                        @endif
                    </div>
                    <input type="url" id="webhook_url" name="webhook_url"
                        value="{{ old('webhook_url', $device->webhook_url) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="https://your-website.com/webhook">
                    <p class="mt-1 text-sm text-slate-500">URL untuk menerima notifikasi pesan masuk secara realtime</p>
                    @error('webhook_url')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div id="gemini_fields"
                    class="{{ old('webhook_type', $device->webhook_type) == 'gemini' ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <label for="gemini_api_key" class="block text-sm font-medium text-slate-300">Gemini API Key</label>
                        @if ($device->gemini_api_key)
                            <button type="button"
                                onclick="testWebhook('{{ route('client.devices.test-webhook', $device) }}', this)"
                                class="text-xs text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                </svg>
                                Test Gemini
                            </button>
                        @endif
                    </div>
                    <input type="password" id="gemini_api_key" name="gemini_api_key"
                        value="{{ old('gemini_api_key', $device->gemini_api_key) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your Gemini API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari Google AI Studio untuk auto-reply</p>
                    @error('gemini_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function toggleWebhookFields() {
            const type = document.getElementById('webhook_type').value;
            document.getElementById('url_fields').classList.toggle('hidden', type !== 'url');
            document.getElementById('gemini_fields').classList.toggle('hidden', type !== 'gemini');
        }

        function testWebhook(url, btn) {
            if (btn.disabled) return;

            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-3 h-3 animate-spin mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Testing...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Webhook delivered successfully!');
                    } else {
                        alert('Webhook test failed: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to connect to gateway');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                });
        }
    </script>
@endpush