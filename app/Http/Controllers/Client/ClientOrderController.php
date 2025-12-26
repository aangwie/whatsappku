<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientOrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('package')->latest()->get();
        return view('client.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
        ]);

        $package = Package::find($request->package_id);

        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $order = auth()->user()->orders()->create([
            'order_number' => $orderNumber,
            'package_id' => $package->id,
            'price' => $package->price,
            'status' => 'pending',
            'ordered_at' => now(),
        ]);

        return redirect()->route('client.orders.index')->with('success', 'Order berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function confirm(Request $request, PackageOrder $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,png,jpeg|max:1024',
        ]);

        if ($request->hasFile('payment_proof')) {
            // Delete old proof if exists
            if ($order->payment_proof) {
                Storage::disk('public')->delete($order->payment_proof);
            }
            $order->payment_proof = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->status = 'paid';
            $order->save();
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function cancel(PackageOrder $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah dibayar atau diproses tidak dapat dibatalkan.');
        }

        $order->delete();

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
