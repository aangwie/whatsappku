<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageOrder;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = PackageOrder::with(['user', 'package'])
            ->where('status', '!=', 'pending')
            ->latest()
            ->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function approve(Request $request, PackageOrder $order)
    {
        $package = $order->package;
        $user = $order->user;

        $order->status = 'approved';
        $order->approved_at = now();

        // Calculate expiration from approved_at (activation time)
        $days = 30;
        if ($package->billing_cycle === 'yearly') {
            $days = 365;
        } elseif ($package->billing_cycle === 'trial_3_days') {
            $days = 3;
        }
        $order->expired_at = now()->addDays($days);
        $order->save();

        // Update User
        $user->package_id = $package->id;
        $user->package_expired_at = $order->expired_at;
        $user->device_limit = $package->device_limit;
        $user->is_device_active = true;
        $user->save();

        return back()->with('success', 'Order disetujui. Paket user telah aktif.');
    }

    public function reject(Request $request, PackageOrder $order)
    {
        $request->validate([
            'admin_note' => 'required|string',
        ]);

        $order->status = 'rejected';
        $order->admin_note = $request->admin_note;
        $order->save();

        return back()->with('success', 'Order ditolak.');
    }

    public function extend(PackageOrder $order)
    {
        if ($order->status !== 'approved') {
            return back()->with('error', 'Hanya pesanan yang sudah disetujui yang dapat diperpanjang.');
        }

        $package = $order->package;
        $days = 30;
        if ($package->billing_cycle === 'yearly') {
            $days = 365;
        } elseif ($package->billing_cycle === 'trial_3_days') {
            $days = 3;
        }

        // Extend from current expired_at or now() if already expired
        $baseDate = $order->expired_at && $order->expired_at->isFuture() ? $order->expired_at : now();
        $order->expired_at = $baseDate->addDays($days);
        $order->save();

        // Update User expiration as well
        $user = $order->user;
        $user->package_expired_at = $order->expired_at;
        $user->save();

        return back()->with('success', 'Masa aktif paket berhasil diperpanjang ' . $days . ' hari.');
    }

    public function destroy(PackageOrder $order)
    {
        $order->delete();
        return back()->with('success', 'Data pesanan berhasil dihapus.');
    }

    public function revoke(PackageOrder $order)
    {
        if ($order->status !== 'approved') {
            return back()->with('error', 'Hanya layanan aktif yang dapat dibatalkan.');
        }

        // Update Order Status
        $order->status = 'rejected';
        $order->admin_note = 'Layanan dibatalkan oleh admin karena pelanggaran aturan (ToS).';
        $order->save();

        // Reset User to default state (like registration)
        $user = $order->user;
        $user->package_id = null;
        $user->package_expired_at = null;
        $user->device_limit = 1; // Default limit
        $user->is_device_active = false; // Deactivate device access
        $user->save();

        return back()->with('success', 'Layanan berhasil dibatalkan dan fitur user telah di-reset.');
    }
}
