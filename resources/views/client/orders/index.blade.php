@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Riwayat Pesanan</h1>
        <p class="text-slate-400 mt-1">Pantau status pesanan dan konfirmasi pembayaran Anda</p>
    </div>

    <div class="glass rounded-xl p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-700">
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">ID Pesanan</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Paket</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Harga</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Tanggal Pesanan</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Status</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Tanggal Berakhir</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Waktu Berakhir</th>
                        <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3 px-2">
                                <span class="text-xs font-mono text-primary-400">{{ $order->order_number ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-2 text-white font-medium">{{ $order->package->name }}</td>
                            <td class="py-3 px-2 text-slate-300">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="py-3 px-2 text-slate-400 text-xs">{{ $order->ordered_at->format('d M Y H:i') }}</td>
                            <td class="py-3 px-2">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                        'paid' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                        'approved' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                        'rejected' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        'expired' => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
                                    ];
                                @endphp
                                <span
                                    class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClasses[$order->status] }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-slate-400 text-xs text-center">
                                {{ $order->expired_at ? $order->expired_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="py-3 px-2 text-slate-400 text-xs">
                                @if($order->status === 'approved' && $order->expired_at)
                                    @php
                                        $diff = now()->diffInDays($order->expired_at, false);
                                    @endphp
                                    @if($diff > 0)
                                        <span class="text-primary-400 font-bold font-mono">{{ ceil($diff) }} Hari</span>
                                    @else
                                        <span class="text-red-400 font-bold">Expired</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($order->status === 'pending')
                                        <button onclick="showPaymentModal({{ $order->id }}, {{ json_encode($order->package) }})"
                                            class="px-3 py-1 rounded bg-primary-600 hover:bg-primary-700 text-white text-xs font-medium transition-colors">
                                            Bayar
                                        </button>
                                    @endif
                                    @if($order->status === 'pending' || $order->status === 'paid')
                                        <button onclick="showConfirmModal({{ $order->id }})"
                                            class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs font-medium transition-colors">
                                            Konfirmasi
                                        </button>
                                    @endif
                                    @if($order->status === 'pending')
                                        <form action="{{ route('client.orders.cancel', $order) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 rounded bg-red-600/20 hover:bg-red-600 border border-red-500/30 text-red-400 hover:text-white text-xs font-medium transition-all">
                                                Batal
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            function showPaymentModal(id, package) {
                const methods = package.payment_methods || [];

                if (methods.includes('link') && methods.includes('qris')) {
                    Swal.fire({
                        title: '<span class="text-white">Pilih Metode Pembayaran</span>',
                        background: '#1e293b',
                        html: `
                                                    <div class="grid grid-cols-2 gap-4 p-2">
                                                        <button onclick="showBankTransferModal(${JSON.stringify(package).replace(/"/g, '&quot;')})" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-slate-800 border border-slate-700 hover:border-primary-500 hover:bg-slate-700/50 transition-all group">
                                                            <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center border border-blue-500/20 group-hover:scale-110 transition-transform">
                                                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                                            </div>
                                                            <span class="text-sm font-bold text-white">Transfer Bank</span>
                                                        </button>
                                                        <button onclick="showQrisPaymentModal(${JSON.stringify(package).replace(/"/g, '&quot;')})" class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-slate-800 border border-slate-700 hover:border-primary-500 hover:bg-slate-700/50 transition-all group">
                                                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center border border-purple-500/20 group-hover:scale-110 transition-transform">
                                                                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                                            </div>
                                                            <span class="text-sm font-bold text-white">Scan QRIS</span>
                                                        </button>
                                                    </div>
                                                `,
                        showConfirmButton: false,
                        showCloseButton: true,
                        closeButtonHtml: '<span class="text-white text-3xl">&times;</span>'
                    });
                } else if (methods.includes('link')) {
                    showBankTransferModal(package);
                } else if (methods.includes('qris')) {
                    showQrisPaymentModal(package);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Metode pembayaran belum ditentukan untuk paket ini.',
                        background: '#1e293b',
                        confirmButtonColor: '#0ea5e9'
                    });
                }
            }

            function showBankTransferModal(package) {
                let bankList = '';
                if (package.bank_accounts && package.bank_accounts.length > 0) {
                    bankList = package.bank_accounts.map(bank => `
                                                <div class="p-3 bg-slate-700/50 rounded-lg border border-slate-600 flex justify-between items-center group">
                                                    <div class="text-left">
                                                        <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">${bank.name}</div>
                                                        <div class="text-sm text-white font-mono font-bold">${bank.number}</div>
                                                    </div>
                                                    <button onclick="navigator.clipboard.writeText('${bank.number}'); Swal.showValidationMessage('Nomor rekening berhasil disalin!')" class="p-2 text-primary-400 hover:bg-primary-500/10 rounded-lg transition-colors" title="Salin">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                                    </button>
                                                </div>
                                            `).join('');
                } else {
                    bankList = '<div class="text-slate-500 italic text-sm py-4">Belum ada informasi rekening bank.</div>';
                }

                Swal.fire({
                    title: '<span class="text-white">Informasi Pembayaran</span>',
                    background: '#1e293b',
                    html: `
                                                <div class="text-left space-y-4">
                                                    <p class="text-slate-300 text-sm">Silakan lakukan transfer ke salah satu rekening di bawah ini:</p>
                                                    <div class="space-y-2">
                                                        ${bankList}
                                                    </div>
                                                    @if(isset($settings['payment_instructions']))
                                                        <div class="mt-4 p-3 bg-primary-500/10 border border-primary-500/20 rounded-lg text-xs text-primary-300">
                                                            {!! $settings['payment_instructions'] !!}
                                                        </div>
                                                    @endif
                                                </div>
                                            `,
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#0ea5e9',
                    showCloseButton: true
                });
            }

            function showQrisPaymentModal(package) {
                Swal.fire({
                    title: '',
                    html: `
                                                <div class="relative group cursor-zoom-out h-full flex flex-col items-center justify-center" onclick="Swal.close()">
                                                    <div class="max-h-[85vh] overflow-hidden flex items-center justify-center">
                                                        <img src="${package.qris_image.startsWith('data:image') ? package.qris_image : '/storage/' + package.qris_image}" alt="QRIS" 
                                                            class="max-w-full max-h-[80vh] w-auto h-auto object-contain shadow-2xl rounded-xl border border-white/10">
                                                    </div>
                                                    <div class="mt-4 text-slate-300 text-sm font-medium">Scan QR Code untuk membayar</div>
                                                    <div class="text-slate-500 text-xs mt-1">(Klik gambar untuk menutup)</div>
                                                </div>
                                            `,
                    width: 'auto',
                    padding: '1.5rem',
                    background: 'transparent',
                    showConfirmButton: false,
                    showCloseButton: true,
                    closeButtonHtml: '<span class="text-white text-4xl">&times;</span>',
                    customClass: {
                        popup: 'bg-transparent shadow-none w-full max-w-4xl',
                        closeButton: 'hover:text-primary-400 transition-colors focus:outline-none'
                    }
                });
            }

            function showConfirmModal(id) {
                Swal.fire({
                    title: '<span class="text-white">Konfirmasi Pembayaran</span>',
                    background: '#1e293b',
                    html: `
                                                                            <form id="confirmForm" action="/client/orders/${id}/confirm" method="POST" enctype="multipart/form-data" class="text-left space-y-4">
                                                                                @csrf
                                                                                <div>
                                                                                    <label class="block text-sm font-medium text-slate-300 mb-1">Unggah Bukti Pembayaran (Max 1Mb)</label>
                                                                                    <input type="file" name="payment_proof" required accept="image/png,image/jpeg,image/jpg" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-700 file:text-slate-300 hover:file:bg-slate-600">
                                                                                </div>
                                                                            </form>
                                                                        `,
                    showCancelButton: true,
                    confirmButtonText: 'Kirim Konfirmasi',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0ea5e9',
                    preConfirm: () => {
                        document.getElementById('confirmForm').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection