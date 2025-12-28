@extends('layouts.app')

@section('title', 'Kirim Pesan Multimedia')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Kirim Pesan Multimedia</h1>
        <p class="text-slate-400 mt-1">Kirim gambar, audio, atau video melalui WhatsApp</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Send Message Form -->
        <div class="glass rounded-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-6">Upload Media</h2>

            @if($devices->count() > 0)
                <form action="{{ route('client.messages.multimedia.send') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div>
                        <label for="device_id" class="block text-sm font-medium text-slate-300 mb-2">Dari Perangkat</label>
                        <select id="device_id" name="device_id" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}">
                                    {{ $device->name }} ({{ $device->phone_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div x-data="{ type: 'individual' }">
                        <div class="mb-4 flex items-center gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="target_type" value="individual" x-model="type"
                                    class="w-4 h-4 text-primary-600 bg-slate-800 border-slate-600 focus:ring-primary-500">
                                <span class="text-sm text-slate-300">Individu</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="target_type" value="group" x-model="type"
                                    class="w-4 h-4 text-primary-600 bg-slate-800 border-slate-600 focus:ring-primary-500">
                                <span class="text-sm text-slate-300">Grup Kontak</span>
                            </label>
                        </div>

                        <div x-show="type === 'individual'">
                            <label for="recipient_number" class="block text-sm font-medium text-slate-300 mb-2">Nomor
                                Tujuan</label>
                            <input type="text" id="recipient_number" name="recipient_number"
                                value="{{ old('recipient_number') }}"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors"
                                placeholder="628123456789">
                            <p class="mt-1 text-sm text-slate-500">Kode negara + nomor, tanpa + atau spasi</p>
                        </div>

                        <div x-show="type === 'group'" x-cloak>
                            <label for="contact_group_id" class="block text-sm font-medium text-slate-300 mb-2">Pilih
                                Grup</label>
                            <select id="contact_group_id" name="contact_group_id"
                                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                                <option value="">Pilih Grup Kontak</option>
                                @foreach($contactGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->contacts_count }} kontak)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="media_type" class="block text-sm font-medium text-slate-300 mb-2">Jenis Media</label>
                        <select id="media_type" name="media_type" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors">
                            <option value="image">Gambar (jpg, png, jpeg)</option>
                            <option value="audio">Audio (mp3, wav, ogg)</option>
                            <option value="video">Video (mp4)</option>
                        </select>
                    </div>

                    <div>
                        <label for="file" class="block text-sm font-medium text-slate-300 mb-2">Pilih File</label>
                        <input type="file" id="file" name="file" required
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-600 file:text-white hover:file:bg-primary-700">
                        <p class="mt-1 text-sm text-slate-500">Maksimal 10MB</p>
                    </div>

                    <div>
                        <label for="caption" class="block text-sm font-medium text-slate-300 mb-2">Kepl (Opsional)</label>
                        <textarea id="caption" name="caption" rows="3"
                            class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors resize-none"
                            placeholder="Tulis caption...">{{ old('caption') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Kirim Media
                    </button>
                </form>
            @else
                <div class="text-center py-8">
                    <p class="text-slate-400 mb-4">Tidak ada perangkat terhubung</p>
                    <a href="{{ route('client.devices.index') }}" class="text-primary-400 hover:text-primary-300">Hubungkan
                        perangkat dulu</a>
                </div>
            @endif
        </div>

        <!-- Info/Preview Section -->
        <div class="glass rounded-xl p-6">
            <h2 class="text-xl font-semibold text-white mb-6">Informasi</h2>
            <div class="space-y-4 text-slate-300">
                <p>Pastikan format file sesuai dengan jenis media yang dipilih:</p>
                <ul class="list-disc list-inside space-y-2 ml-2">
                    <li><span class="text-white font-medium">Gambar:</span> JPG, JPEG, PNG (Max 5MB disarankan)</li>
                    <li><span class="text-white font-medium">Audio:</span> MP3, OGG (Max 10MB)</li>
                    <li><span class="text-white font-medium">Video:</span> MP4 (Max 10MB)</li>
                </ul>
                <p class="mt-4 text-sm text-slate-400">
                    Catatan: File yang dikirim akan disimpan sementara di server untuk diteruskan ke WhatsApp Gateway,
                    kemudian URL publik file tersebut akan dikirimkan ke penerima.
                </p>
            </div>
        </div>
    </div>
@endsection