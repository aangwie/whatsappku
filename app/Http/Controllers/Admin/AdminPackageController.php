<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'message_limit' => 'required|integer|min:0',
            'device_limit' => 'required|integer|min:1',
            'billing_cycle' => 'required|in:monthly,yearly,trial_3_days',
            'payment_methods' => 'required|array|min:1',
            'payment_methods.*' => 'in:link,qris',
            'bank_accounts' => 'nullable|array',
            'qris_image' => 'nullable|required_if:payment_methods,qris|image|mimes:jpg,png,jpeg|max:1024',
            'features' => 'nullable|array',
        ]);

        if ($request->hasFile('qris_image')) {
            $file = $request->file('qris_image');
            $type = $file->getClientOriginalExtension();
            $data = file_get_contents($file->getRealPath());
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            $validated['qris_image'] = $base64;
        }

        Package::create($validated);

        return back()->with('success', 'Paket berhasil dibuat.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'message_limit' => 'required|integer|min:0',
            'device_limit' => 'required|integer|min:1',
            'billing_cycle' => 'required|in:monthly,yearly,trial_3_days',
            'payment_methods' => 'required|array|min:1',
            'payment_methods.*' => 'in:link,qris',
            'bank_accounts' => 'nullable|array',
            'qris_image' => 'nullable|image|mimes:jpg,png,jpeg|max:1024',
            'features' => 'nullable|array',
        ]);

        if ($request->hasFile('qris_image')) {
            $file = $request->file('qris_image');
            $type = $file->getClientOriginalExtension();
            $data = file_get_contents($file->getRealPath());
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            $validated['qris_image'] = $base64;
        }

        $package->update($validated);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        // Optional: Check if package is used by users before deleting
        if ($package->users()->count() > 0) {
            return back()->withErrors(['package' => 'Tidak dapat menghapus paket yang masih digunakan oleh pelanggan.']);
        }

        $package->delete();

        return back()->with('success', 'Paket berhasil dihapus.');
    }
}
