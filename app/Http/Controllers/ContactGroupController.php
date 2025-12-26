<?php

namespace App\Http\Controllers;

use App\Models\ContactGroup;
use Illuminate\Http\Request;

class ContactGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = auth()->user()->contactGroups()->withCount('contacts')->get();
        return view('contact-groups.index', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        auth()->user()->contactGroups()->create($validated);

        return back()->with('success', 'Grup kontak berhasil dibuat.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContactGroup $contactGroup)
    {
        if ($contactGroup->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $contactGroup->update($validated);

        return back()->with('success', 'Grup kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContactGroup $contactGroup)
    {
        if ($contactGroup->user_id !== auth()->id()) {
            abort(403);
        }

        $contactGroup->delete();

        return back()->with('success', 'Grup kontak berhasil dihapus.');
    }
}
