<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $groups = $user->contactGroups()->get();

        $query = $user->contacts()->with('group');

        if ($request->has('group_id') && $request->group_id != '') {
            $query->where('contact_group_id', $request->group_id);
        }

        $contacts = $query->get();

        return view('contacts.index', compact('contacts', 'groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'contact_group_id' => 'nullable|exists:contact_groups,id',
        ]);

        // Security check for group_id
        if ($validated['contact_group_id']) {
            $group = ContactGroup::find($validated['contact_group_id']);
            if (!$group || $group->user_id !== auth()->id()) {
                $validated['contact_group_id'] = null;
            }
        }

        // Format phone number
        if (substr($validated['phone_number'], 0, 1) === '0') {
            $validated['phone_number'] = '62' . substr($validated['phone_number'], 1);
        }

        auth()->user()->contacts()->create($validated);

        return back()->with('success', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'contact_group_id' => 'nullable|exists:contact_groups,id',
        ]);

        // Security check for group_id
        if ($validated['contact_group_id']) {
            $group = ContactGroup::find($validated['contact_group_id']);
            if (!$group || $group->user_id !== auth()->id()) {
                $validated['contact_group_id'] = null;
            }
        }

        // Format phone number
        if (substr($validated['phone_number'], 0, 1) === '0') {
            $validated['phone_number'] = '62' . substr($validated['phone_number'], 1);
        }

        $contact->update($validated);

        return back()->with('success', 'Kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $contact->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }
}
