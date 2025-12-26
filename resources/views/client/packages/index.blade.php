@extends('layouts.app')

@section('title', 'Paket Langganan')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Paket Langganan</h1>
        <p class="text-slate-400 mt-1">Pilih paket yang sesuai dengan kebutuhan bisnis Anda</p>
    </div>

    @if($userPackage)
        <div class="mb-10 glass rounded-xl p-6 border-l-4 border-primary-500">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div>
                    <h2 class="text-xl font-semibold text-white">Paket Aktif Anda: <span
                            class="text-primary-400 font-bold ml-1">{{ $userPackage->name }}</span></h2>
                    <div class="flex items-center gap-4 mt-2">
                        <div class="flex items-center gap-1 text-slate-300">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Limit Pesan: {{ number_format($userPackage->message_limit) }}</span>
                        </div>
                        <div class="flex items-center gap-1 text-slate-300">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Siklus: {{ $userPackage->billing_cycle === 'yearly' ? 'Tahunan' : 'Bulanan' }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col items-end">
                    <div class="text-sm text-slate-400 mb-1">Pesan Terpakai</div>
                    <div class="text-2xl font-bold text-white">
                        {{ number_format(auth()->user()->messages()->count()) }} /
                        {{ number_format($userPackage->message_limit) }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($packages as $package)
            <div
                class="glass relative rounded-2xl p-8 flex flex-col h-full border border-slate-700/50 transition-all hover:border-primary-500/50 hover:translate-y-[-4px] overflow-hidden group">
                @if($userPackage && $userPackage->id === $package->id)
                    <div
                        class="absolute top-0 right-0 py-1 px-4 bg-primary-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-bl-xl">
                        Aktif
                    </div>
                @endif

                <div class="mb-6">
                    <h3 class="text-xl font-bold text-white mb-2">{{ $package->name }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ $package->description }}</p>
                </div>

                <div class="mb-8">
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-bold text-white">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                        <span class="text-slate-500 text-sm">/
                            {{ $package->billing_cycle === 'yearly' ? 'Tahun' : 'Bulan' }}</span>
                    </div>
                </div>

                <div class="space-y-3 mb-8 flex-grow">
                    @if($package->features)
                        @foreach($package->features as $feature)
                            <div class="flex items-start gap-3 text-sm">
                                <div class="mt-0.5">
                                    @if($feature['supported'] ?? false)
                                        <div
                                            class="w-5 h-5 rounded-full bg-green-500/10 flex items-center justify-center border border-green-500/20">
                                            <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    @else
                                        <div
                                            class="w-5 h-5 rounded-full bg-red-500/10 flex items-center justify-center border border-red-500/20">
                                            <svg class="w-3 h-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <span class="{{ ($feature['supported'] ?? false) ? 'text-slate-200' : 'text-slate-500 line-through' }}">
                                    {{ $feature['name'] }}
                                </span>
                            </div>
                        @endforeach
                    @endif
                </div>

                <form action="{{ route('client.orders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="package_id" value="{{ $package->id }}">
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl {{ ($userPackage && $userPackage->id === $package->id) ? 'bg-slate-700/50 text-slate-300 cursor-default' : 'bg-primary-600 hover:bg-primary-700 text-white shadow-lg shadow-primary-500/20' }} font-bold text-center transition-all">
                        {{ ($userPackage && $userPackage->id === $package->id) ? 'Paket Aktif' : 'Order Sekarang' }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>
    @push('scripts')
        <script>
            function showQrisModal(imagePath, packageName) {
                Swal.fire({
                    title: `<span class="text-white">Scan QRIS - ${packageName}</span>`,
                    background: '#1e293b',
                    html: `
                                            <div class="p-4 bg-white rounded-xl mb-4">
                                                <img src="${imagePath}" alt="QRIS" class="w-full h-auto mx-auto rounded-lg">
                                            </div>
                                            <p class="text-sm text-slate-400">Silakan scan kode QR di atas untuk melakukan pembayaran.</p>
                                        `,
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#0ea5e9'
                });
            }
        </script>
    @endpush
@endsection