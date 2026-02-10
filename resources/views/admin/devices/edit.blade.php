@extends('layouts.app')

@section('title', 'Edit Perangkat')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.devices.index') }}"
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
        <form action="{{ route('admin.devices.update', $device) }}" method="POST" class="space-y-6">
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
                    <optgroup label="AI Auto-Reply">
                        <option value="deepseek" {{ old('webhook_type', $device->webhook_type) == 'deepseek' ? 'selected' : '' }}>
<<<<<<< HEAD
                            🤖 Deepseek AI</option>
                        <option value="gemini" {{ old('webhook_type', $device->webhook_type) == 'gemini' ? 'selected' : '' }}>
                            ✨ Google Gemini</option>
                        <option value="chatgpt" {{ old('webhook_type', $device->webhook_type) == 'chatgpt' ? 'selected' : '' }}>
                            💬 ChatGPT (OpenAI)</option>
                        <option value="groq" {{ old('webhook_type', $device->webhook_type) == 'groq' ? 'selected' : '' }}>
                            ⚡ Groq (Llama)</option>
                        <option value="claude" {{ old('webhook_type', $device->webhook_type) == 'claude' ? 'selected' : '' }}>
                            🧠 Claude (Anthropic)</option>
                        <option value="zepai" {{ old('webhook_type', $device->webhook_type) == 'zepai' ? 'selected' : '' }}>
                            🚀 ZepAI</option>
                    </optgroup>
                </select>
                <p class="mt-1 text-sm text-slate-500">Pilih provider AI untuk fitur auto-reply otomatis</p>
            </div>

            <div id="url_fields" class="{{ old('webhook_type', $device->webhook_type) == 'url' ? '' : 'hidden' }}">
                <div class="flex items-center justify-between mb-2">
                    <label for="webhook_url" class="block text-sm font-medium text-slate-300">Webhook URL</label>
                    @if ($device->webhook_url)
                    <button type="button"
                        onclick="testWebhook('{{ route('admin.devices.test-webhook', $device) }}', this)"
                        class="text-xs text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        </svg>
                        Test Webhook
                    </button>
                    @endif
=======
                            Deepseek AI (Auto-Reply)</option>
                        <option value="gemini" {{ old('webhook_type', $device->webhook_type) == 'gemini' ? 'selected' : '' }}>
                            Gemini AI (Auto-Reply)</option>
                        <option value="zepai" {{ old('webhook_type', $device->webhook_type) == 'zepai' ? 'selected' : '' }}>
                            ZepAi (Auto-Reply)</option>
                        <option value="chatgpt" {{ old('webhook_type', $device->webhook_type) == 'chatgpt' ? 'selected' : '' }}>
                            ChatGPT (Auto-Reply)</option>
                    </select>
                </div>

                <!-- AI Provider API Key Status -->
                <div id="api_key_status"
                    class="p-4 rounded-lg bg-slate-800/30 border border-slate-700 {{ $device->webhook_type == 'none' || $device->webhook_type == 'url' ? 'hidden' : '' }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium text-slate-300">Status API Key:</span>
                            @php
                                $activeKey = match ($device->webhook_type) {
                                    'deepseek' => $device->deepseek_api_key,
                                    'gemini' => $device->gemini_api_key,
                                    'zepai' => $device->zepai_api_key,
                                    'chatgpt' => $device->chatgpt_api_key,
                                    default => null,
                                };
                            @endphp
                            @if($activeKey)
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">
                                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">
                                    <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                                    Belum Dikonfigurasi
                                </span>
                            @endif
                        </div>
                        <span class="text-xs text-slate-500">Provider: {{ ucfirst($device->webhook_type) }}</span>
                    </div>
                </div>

                <div id="url_fields" class="{{ old('webhook_type', $device->webhook_type) == 'url' ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <label for="webhook_url" class="block text-sm font-medium text-slate-300">Webhook URL</label>
                        @if ($device->webhook_url)
                            <button type="button"
                                onclick="testWebhook('{{ route('admin.devices.test-webhook', $device) }}', this)"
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
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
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

<<<<<<< HEAD
            <div id="ai_api_key_fields"
                class="{{ in_array(old('webhook_type', $device->webhook_type), ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai']) ? '' : 'hidden' }}">
                <div class="flex items-center justify-between mb-2">
                    <label for="ai_api_key" class="block text-sm font-medium text-slate-300">
                        <span id="ai_api_key_label">API Key</span>
                    </label>
                    @if ($device->deepseek_api_key)
                    <button type="button"
                        onclick="testWebhook('{{ route('admin.devices.test-webhook', $device) }}', this)"
                        class="text-xs text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        </svg>
                        Test AI
                    </button>
                    @endif
=======
                <!-- Deepseek API Key -->
                <div id="deepseek_fields"
                    class="{{ old('webhook_type', $device->webhook_type) == 'deepseek' ? '' : 'hidden' }}">
                    <label for="deepseek_api_key" class="block text-sm font-medium text-slate-300 mb-2">Deepseek API
                        Key</label>
                    <input type="password" id="deepseek_api_key" name="deepseek_api_key"
                        value="{{ old('deepseek_api_key', $device->deepseek_api_key) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your Deepseek API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://platform.deepseek.com"
                            target="_blank" class="text-primary-400 hover:underline">Deepseek</a> untuk auto-reply</p>
                    @error('deepseek_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                </div>
                <input type="password" id="ai_api_key" name="ai_api_key"
                    value="{{ old('ai_api_key') }}"
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                    placeholder="Enter your API Key">
                <p class="mt-1 text-sm text-slate-500" id="ai_api_key_help">Masukkan API Key dari provider AI yang dipilih</p>
                <div class="mt-2 p-3 rounded-lg bg-slate-800/30 border border-slate-700" id="ai_provider_info">
                    <p class="text-xs text-slate-400" id="ai_provider_link"></p>
                </div>
                @error('ai_api_key')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

<<<<<<< HEAD
            <button type="submit"
                class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Device Logs Section -->
    <div class="glass rounded-xl p-8 mt-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-white">Log Aktivitas</h2>
                <p class="text-slate-400 text-sm mt-1">50 aktivitas terbaru dari perangkat ini</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="clearLogs()"
                    class="px-3 py-1.5 text-xs font-medium text-red-400 hover:bg-red-400/10 rounded-lg transition-colors border border-red-400/20">
                    Bersihkan Log
=======
                <!-- Gemini API Key -->
                <div id="gemini_fields"
                    class="{{ old('webhook_type', $device->webhook_type) == 'gemini' ? '' : 'hidden' }}">
                    <label for="gemini_api_key" class="block text-sm font-medium text-slate-300 mb-2">Gemini API Key</label>
                    <input type="password" id="gemini_api_key" name="gemini_api_key"
                        value="{{ old('gemini_api_key', $device->gemini_api_key) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your Gemini API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://ai.google.dev"
                            target="_blank" class="text-primary-400 hover:underline">Google AI</a> untuk auto-reply</p>
                    @error('gemini_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ZepAi API Key -->
                <div id="zepai_fields" class="{{ old('webhook_type', $device->webhook_type) == 'zepai' ? '' : 'hidden' }}">
                    <label for="zepai_api_key" class="block text-sm font-medium text-slate-300 mb-2">ZepAi API Key</label>
                    <input type="password" id="zepai_api_key" name="zepai_api_key"
                        value="{{ old('zepai_api_key', $device->zepai_api_key) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your ZepAi API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://www.getzep.com"
                            target="_blank" class="text-primary-400 hover:underline">ZepAi</a> untuk auto-reply</p>
                    @error('zepai_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ChatGPT API Key -->
                <div id="chatgpt_fields"
                    class="{{ old('webhook_type', $device->webhook_type) == 'chatgpt' ? '' : 'hidden' }}">
                    <label for="chatgpt_api_key" class="block text-sm font-medium text-slate-300 mb-2">ChatGPT API
                        Key</label>
                    <input type="password" id="chatgpt_api_key" name="chatgpt_api_key"
                        value="{{ old('chatgpt_api_key', $device->chatgpt_api_key) }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your OpenAI API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://platform.openai.com"
                            target="_blank" class="text-primary-400 hover:underline">OpenAI</a> untuk auto-reply</p>
                    @error('chatgpt_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Simpan Perubahan
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                </button>
                <button type="button" onclick="loadLogs()"
                    class="p-2 text-slate-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        </div>

<<<<<<< HEAD
        <div id="log_container"
            class="bg-slate-900/50 rounded-lg p-4 font-mono text-xs overflow-y-auto max-h-[400px] space-y-1 border border-slate-700">
            <div class="text-slate-500 italic">Memuat log...</div>
=======
        <!-- Device Logs Section -->
        <div class="glass rounded-xl p-8 mt-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Log Aktivitas</h2>
                    <p class="text-slate-400 text-sm mt-1">50 aktivitas terbaru dari perangkat ini</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="clearLogs()"
                        class="px-3 py-1.5 text-xs font-medium text-red-400 hover:bg-red-400/10 rounded-lg transition-colors border border-red-400/20">
                        Bersihkan Log
                    </button>
                    <button type="button" onclick="loadLogs()"
                        class="p-2 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Test Button -->
            <div class="mt-8 pt-8 border-t border-slate-700">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-white">Test AI / Webhook</h3>
                    <button type="button" onclick="testWebhook('{{ route('admin.devices.test-webhook', $device) }}', this)"
                        id="testBtn"
                        class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Test AI / Webhook
                    </button>
                </div>
            </div>

            <div id="log_container"
                class="bg-slate-900/50 rounded-lg p-4 font-mono text-xs overflow-y-auto max-h-[400px] space-y-1 border border-slate-700">
                <div class="text-slate-500 italic">Memuat log...</div>
            </div>
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
        </div>
    </div>
</div>
@endsection
@push('scripts')
<<<<<<< HEAD
<script>
    const AI_PROVIDERS = ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai'];
    const API_KEYS = {
        deepseek: '{{ $device->deepseek_api_key }}',
        gemini: '{{ $device->gemini_api_key }}',
        chatgpt: '{{ $device->chatgpt_api_key }}',
        groq: '{{ $device->groq_api_key }}',
        claude: '{{ $device->claude_api_key }}',
        zepai: '{{ $device->zepai_api_key }}'
    };

    const PROVIDER_INFO = {
        deepseek: {
            label: 'Deepseek API Key',
            help: 'Dapatkan API Key dari platform.deepseek.com',
            link: 'https://platform.deepseek.com'
        },
        gemini: {
            label: 'Google Gemini API Key',
            help: 'Dapatkan API Key dari Google AI Studio',
            link: 'https://aistudio.google.com/apikey'
        },
        chatgpt: {
            label: 'OpenAI API Key',
            help: 'Dapatkan API Key dari platform.openai.com',
            link: 'https://platform.openai.com/api-keys'
        },
        groq: {
            label: 'Groq API Key',
            help: 'Dapatkan API Key dari console.groq.com',
            link: 'https://console.groq.com/keys'
        },
        claude: {
            label: 'Anthropic API Key',
            help: 'Dapatkan API Key dari console.anthropic.com',
            link: 'https://console.anthropic.com/settings/keys'
        },
        zepai: {
            label: 'ZepAI API Key',
            help: 'Dapatkan API Key dari ZepAI Dashboard',
            link: 'https://zepai.com'
        }
    };

    function toggleWebhookFields() {
        const type = document.getElementById('webhook_type').value;
        const isAI = AI_PROVIDERS.includes(type);

        document.getElementById('url_fields').classList.toggle('hidden', type !== 'url');
        document.getElementById('ai_api_key_fields').classList.toggle('hidden', !isAI);

        const info = PROVIDER_INFO[type];
        document.getElementById('ai_api_key_label').innerText = info.label;
        document.getElementById('ai_api_key_help').innerText = info.help;
        document.getElementById('ai_provider_link').innerHTML = `<a href="${info.link}" target="_blank" class="text-primary-400 hover:underline">🔗 ${info.link}</a>`;

        // Only update value if there is no old value from validation error, or if we are not handling validation errors right now
        if (!'{{ old('
            ai_api_key ') }}') {
            document.getElementById('ai_api_key').value = API_KEYS[type] || '';
        }
    }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', toggleWebhookFields);

    // Logs Handling
    function loadLogs() {
        const container = document.getElementById('log_container');
        fetch('{{ route('
                admin.devices.logs ', $device) }}')
            .then(response => response.json())
            .then(data => {
                if (data.logs && data.logs.length > 0) {
                    container.innerHTML = data.logs.map(log =>
                        `<div class="py-1 border-b border-white/5 last:border-0">
                                        <span class="text-primary-400">${log.split('] ')[0]}]</span>
                                        <span class="text-slate-300">${log.split('] ').slice(1).join('] ')}</span>
                                    </div>`
                    ).join('');
                } else {
                    container.innerHTML = '<div class="text-slate-500 italic">Belum ada aktivitas tercatat.</div>';
=======
    <script>
        function toggleWebhookFields() {
            const type = document.getElementById('webhook_type').value;
            const isAiProvider = ['deepseek', 'gemini', 'zepai', 'chatgpt'].includes(type);

            document.getElementById('url_fields').classList.toggle('hidden', type !== 'url');
            document.getElementById('deepseek_fields').classList.toggle('hidden', type !== 'deepseek');
            document.getElementById('gemini_fields').classList.toggle('hidden', type !== 'gemini');
            document.getElementById('zepai_fields').classList.toggle('hidden', type !== 'zepai');
            document.getElementById('chatgpt_fields').classList.toggle('hidden', type !== 'chatgpt');
            document.getElementById('api_key_status').classList.toggle('hidden', !isAiProvider);
        }

        // Logs Handling
        function loadLogs() {
            const container = document.getElementById('log_container');
            fetch('{{ route('admin.devices.logs', $device) }}')
                .then(response => response.json())
                .then(data => {
                    if (data.logs && data.logs.length > 0) {
                        container.innerHTML = data.logs.map(log =>
                            `<div class="py-1 border-b border-white/5 last:border-0">
                                            <span class="text-primary-400">${log.split('] ')[0]}]</span>
                                            <span class="text-slate-300">${log.split('] ').slice(1).join('] ')}</span>
                                        </div>`
                        ).join('');
                    } else {
                        container.innerHTML = '<div class="text-slate-500 italic">Belum ada aktivitas tercatat.</div>';
                    }
                })
                .catch(err => {
                    container.innerHTML = '<div class="text-red-400">Gagal memuat log.</div>';
                });
        }

        function clearLogs() {
            if (!confirm('Hapus semua log untuk perangkat ini?')) return;
            fetch('{{ route('admin.devices.clear-logs', $device) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
                }
            })
            .catch(err => {
                container.innerHTML = '<div class="text-red-400">Gagal memuat log.</div>';
            });
    }

    function clearLogs() {
        if (!confirm('Hapus semua log untuk perangkat ini?')) return;
        fetch('{{ route('
                admin.devices.clear - logs ', $device) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
            .then(() => loadLogs());
    }

    // Load logs on mount and every 10 seconds
    loadLogs();
    setInterval(loadLogs, 10000);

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
<<<<<<< HEAD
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
=======
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Test berhasil! Lihat log untuk hasil AI/Webhook.');
                    } else {
                        alert('Test gagal: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal terhubung ke gateway');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                });
        }
    </script>
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
@endpush