@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.devices.index') }}"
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
        <form action="{{ route('admin.devices.store') }}" method="POST" class="space-y-6">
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
                <label for="webhook_type" class="block text-sm font-medium text-slate-300 mb-2">Tipe Webhook</label>
                <select id="webhook_type" name="webhook_type"
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                    onchange="toggleWebhookFields()">
                    <option value="none" {{ old('webhook_type', 'none') == 'none' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="url" {{ old('webhook_type') == 'url' ? 'selected' : '' }}>Webhook URL (Push)
                    </option>
                    <optgroup label="AI Auto-Reply">
                        <option value="deepseek" {{ old('webhook_type') == 'deepseek' ? 'selected' : '' }}>🤖 Deepseek AI</option>
                        <option value="gemini" {{ old('webhook_type') == 'gemini' ? 'selected' : '' }}>✨ Google Gemini</option>
                        <option value="chatgpt" {{ old('webhook_type') == 'chatgpt' ? 'selected' : '' }}>💬 ChatGPT (OpenAI)</option>
                        <option value="groq" {{ old('webhook_type') == 'groq' ? 'selected' : '' }}>⚡ Groq (Llama)</option>
                        <option value="claude" {{ old('webhook_type') == 'claude' ? 'selected' : '' }}>🧠 Claude (Anthropic)</option>
                        <option value="zepai" {{ old('webhook_type') == 'zepai' ? 'selected' : '' }}>🚀 ZepAI</option>
                    </optgroup>
                </select>
                <p class="mt-1 text-sm text-slate-500">Pilih provider AI untuk fitur auto-reply otomatis</p>
            </div>

            <div id="url_fields" class="{{ old('webhook_type') == 'url' ? '' : 'hidden' }}">
                <label for="webhook_url" class="block text-sm font-medium text-slate-300 mb-2">Webhook URL</label>
                <input type="url" id="webhook_url" name="webhook_url" value="{{ old('webhook_url') }}"
                    class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                    placeholder="https://your-website.com/webhook">
                <p class="mt-1 text-sm text-slate-500">URL untuk menerima notifikasi pesan masuk secara realtime</p>
                @error('webhook_url')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div id="ai_api_key_fields" class="{{ in_array(old('webhook_type'), ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai']) ? '' : 'hidden' }}">
                <label for="ai_api_key" class="block text-sm font-medium text-slate-300 mb-2">
                    <span id="ai_api_key_label">API Key</span>
                </label>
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

            <button type="submit"
                class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                Buat Perangkat
            </button>
        </form>
    </div>

<<<<<<< HEAD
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

@push('scripts')
<script>
    const AI_PROVIDERS = ['deepseek', 'gemini', 'chatgpt', 'groq', 'claude', 'zepai'];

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

        if (isAI && PROVIDER_INFO[type]) {
            const info = PROVIDER_INFO[type];
            document.getElementById('ai_api_key_label').innerText = info.label;
            document.getElementById('ai_api_key_help').innerText = info.help;
            document.getElementById('ai_provider_link').innerHTML = `<a href="${info.link}" target="_blank" class="text-primary-400 hover:underline">🔗 ${info.link}</a>`;
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', toggleWebhookFields);
</script>
=======
    <div class="max-w-xl">
        <div class="glass rounded-xl p-8">
            <form action="{{ route('admin.devices.store') }}" method="POST" class="space-y-6">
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
                    <label for="webhook_type" class="block text-sm font-medium text-slate-300 mb-2">Tipe Webhook</label>
                    <select id="webhook_type" name="webhook_type"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        onchange="toggleWebhookFields()">
                        <option value="none" {{ old('webhook_type') == 'none' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="url" {{ old('webhook_type', 'url') == 'url' ? 'selected' : '' }}>Webhook URL (Push)
                        </option>
                        <option value="deepseek" {{ old('webhook_type') == 'deepseek' ? 'selected' : '' }}>Deepseek AI
                            (Auto-Reply)</option>
                        <option value="gemini" {{ old('webhook_type') == 'gemini' ? 'selected' : '' }}>Gemini AI (Auto-Reply)
                        </option>
                        <option value="zepai" {{ old('webhook_type') == 'zepai' ? 'selected' : '' }}>ZepAi (Auto-Reply)
                        </option>
                        <option value="chatgpt" {{ old('webhook_type') == 'chatgpt' ? 'selected' : '' }}>ChatGPT (Auto-Reply)
                        </option>
                    </select>
                </div>

                <div id="url_fields" class="{{ old('webhook_type', 'url') == 'url' ? '' : 'hidden' }}">
                    <label for="webhook_url" class="block text-sm font-medium text-slate-300 mb-2">Webhook URL</label>
                    <input type="url" id="webhook_url" name="webhook_url" value="{{ old('webhook_url') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="https://your-website.com/webhook">
                    <p class="mt-1 text-sm text-slate-500">URL untuk menerima notifikasi pesan masuk secara realtime</p>
                    @error('webhook_url')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deepseek API Key -->
                <div id="deepseek_fields" class="{{ old('webhook_type') == 'deepseek' ? '' : 'hidden' }}">
                    <label for="deepseek_api_key" class="block text-sm font-medium text-slate-300 mb-2">Deepseek API
                        Key</label>
                    <input type="password" id="deepseek_api_key" name="deepseek_api_key"
                        value="{{ old('deepseek_api_key') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your Deepseek API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://platform.deepseek.com"
                            target="_blank" class="text-primary-400 hover:underline">Deepseek</a> untuk auto-reply</p>
                    @error('deepseek_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gemini API Key -->
                <div id="gemini_fields" class="{{ old('webhook_type') == 'gemini' ? '' : 'hidden' }}">
                    <label for="gemini_api_key" class="block text-sm font-medium text-slate-300 mb-2">Gemini API Key</label>
                    <input type="password" id="gemini_api_key" name="gemini_api_key" value="{{ old('gemini_api_key') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your Gemini API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://ai.google.dev"
                            target="_blank" class="text-primary-400 hover:underline">Google AI</a> untuk auto-reply</p>
                    @error('gemini_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ZepAi API Key -->
                <div id="zepai_fields" class="{{ old('webhook_type') == 'zepai' ? '' : 'hidden' }}">
                    <label for="zepai_api_key" class="block text-sm font-medium text-slate-300 mb-2">ZepAi API Key</label>
                    <input type="password" id="zepai_api_key" name="zepai_api_key" value="{{ old('zepai_api_key') }}"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                        placeholder="Enter your ZepAi API Key">
                    <p class="mt-1 text-sm text-slate-500">Gunakan API Key dari <a href="https://www.getzep.com"
                            target="_blank" class="text-primary-400 hover:underline">ZepAi</a> untuk auto-reply</p>
                    @error('zepai_api_key')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ChatGPT API Key -->
                <div id="chatgpt_fields" class="{{ old('webhook_type') == 'chatgpt' ? '' : 'hidden' }}">
                    <label for="chatgpt_api_key" class="block text-sm font-medium text-slate-300 mb-2">ChatGPT API
                        Key</label>
                    <input type="password" id="chatgpt_api_key" name="chatgpt_api_key" value="{{ old('chatgpt_api_key') }}"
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

@push('scripts')
    <script>
        function toggleWebhookFields() {
            const type = document.getElementById('webhook_type').value;
            document.getElementById('url_fields').classList.toggle('hidden', type !== 'url');
            document.getElementById('deepseek_fields').classList.toggle('hidden', type !== 'deepseek');
            document.getElementById('gemini_fields').classList.toggle('hidden', type !== 'gemini');
            document.getElementById('zepai_fields').classList.toggle('hidden', type !== 'zepai');
            document.getElementById('chatgpt_fields').classList.toggle('hidden', type !== 'chatgpt');
        }
    </script>
>>>>>>> e50d5a18a9ab64a21c1fbec184d1d13124d884f5
@endpush