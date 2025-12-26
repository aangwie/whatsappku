@extends('layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Manajemen Pesanan</h1>
        <p class="text-slate-400 mt-1">Tinjau dan setujui pembayaran paket langganan</p>
    </div>

    <div class="glass rounded-xl p-6">
        <div class="overflow-x-auto">
            <table id="ordersTable" class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-700">
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">ID Pesanan</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">User</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Paket</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Tanggal Order</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Bukti Bayar</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Status</th>
                        <th class="text-left py-3 px-2 text-slate-400 font-medium">Sisa Waktu</th>
                        <th class="text-right py-3 px-2 text-slate-400 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($orders as $order)
                        <tr class="hover:bg-slate-800/30">
                            <td class="py-3 px-2">
                                <span class="text-xs font-mono text-primary-400">{{ $order->order_number ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-2">
                                <div class="text-white font-medium">{{ $order->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $order->user->email }}</div>
                            </td>
                            <td class="py-3 px-2 text-slate-300">{{ $order->package->name }}</td>
                            <td class="py-3 px-2 text-slate-400 text-xs">{{ $order->ordered_at->format('d M Y H:i') }}</td>
                            <td class="py-3 px-2">
                                @if($order->payment_proof)
                                    <button onclick="viewProof('{{ asset('storage/' . $order->payment_proof) }}')"
                                        class="text-primary-400 hover:underline text-xs">Lihat Bukti</button>
                                @else
                                    <span class="text-slate-600 text-xs">-</span>
                                @endif
                            </td>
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
                            <td class="py-3 px-2 text-slate-400 text-xs">
                                @if($order->status === 'approved' && $order->expired_at)
                                    @php
                                        $diff = now()->diffInDays($order->expired_at, false);
                                    @endphp
                                    @if($diff > 0)
                                        <span class="text-primary-400 font-bold">{{ ceil($diff) }} Hari</span>
                                    @else
                                        <span class="text-red-400 font-bold">Expired</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($order->status === 'paid' || $order->status === 'pending')
                                        <form action="{{ route('admin.orders.approve', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 rounded bg-green-600 hover:bg-green-700 text-white text-xs font-medium transition-colors"
                                                onclick="return confirm('Setujui order ini?')">
                                                Approve
                                            </button>
                                        </form>
                                        <button onclick="rejectOrder({{ $order->id }})"
                                            class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white text-xs font-medium transition-colors">
                                            Reject
                                        </button>
                                    @endif

                                    @if($order->status === 'approved' || $order->status === 'expired')
                                        <form action="{{ route('admin.orders.extend', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="p-1.5 rounded-lg bg-primary-500/10 text-primary-400 hover:bg-primary-500 hover:text-white transition-all"
                                                title="Perpanjang">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    @if($order->status === 'approved')
                                        <form action="{{ route('admin.orders.revoke', $order->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Batalkan layanan ini karena pelanggaran ToS? Fitur user akan di-reset.');">
                                            @csrf
                                            <button type="submit"
                                                class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all"
                                                title="Batalkan Layanan (ToS)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    @if($order->status === 'expired' || $order->status === 'rejected')
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Hapus data pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all"
                                                title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#ordersTable').DataTable({
                    dom: '<"flex flex-wrap items-center justify-between gap-4 mb-4"lf>rtip',
                });
            });

            function viewProof(url) {
                Swal.fire({
                    title: 'Bukti Pembayaran',
                    imageUrl: url,
                    imageAlt: 'Bukti Pembayaran',
                    background: '#1e293b',
                    confirmButtonColor: '#0ea5e9',
                });
            }

            function rejectOrder(id) {
                Swal.fire({
                    title: '<span class="text-white">Reject Order</span>',
                    background: '#1e293b',
                    html: `
                                    <form id="rejectForm" action="/admin/orders/${id}/reject" method="POST" class="text-left space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1">Alasan Penolakan</label>
                                            <textarea name="admin_note" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:border-primary-500"></textarea>
                                        </div>
                                    </form>
                                `,
                    showCancelButton: true,
                    confirmButtonText: 'Reject',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#ef4444',
                    preConfirm: () => {
                        document.getElementById('rejectForm').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection