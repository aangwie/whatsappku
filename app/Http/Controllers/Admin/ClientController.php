<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display list of clients
     */
    public function index()
    {
        $clients = User::where('role', 'client')
            ->withCount('devices')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Show create client form
     */
    public function create()
    {
        return view('admin.clients.create');
    }

    /**
     * Store new client
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'device_limit' => 'required|integer|min:1|max:100',
            'is_device_active' => 'required|boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone_number' => $validated['phone_number'] ?? null,
            'role' => 'client',
            'api_key' => User::generateApiKey(),
            'device_limit' => $validated['device_limit'],
            'is_active' => true,
            'is_device_active' => $validated['is_device_active'],
        ]);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client created successfully. API Key: ' . $user->api_key);
    }

    /**
     * Show edit client form
     */
    public function edit(User $client)
    {
        if ($client->role !== 'client') {
            abort(404);
        }
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Update client
     */
    public function update(Request $request, User $client)
    {
        if ($client->role !== 'client') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $client->id,
            'password' => 'nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'device_limit' => 'required|integer|min:1|max:100',
            'is_active' => 'boolean',
            'is_device_active' => 'required|boolean',
        ]);

        $client->name = $validated['name'];
        $client->email = $validated['email'];
        $client->phone_number = $validated['phone_number'] ?? null;
        $client->device_limit = $validated['device_limit'];
        $client->is_active = $request->has('is_active');
        $client->is_device_active = $validated['is_device_active'];

        if (!empty($validated['password'])) {
            $client->password = bcrypt($validated['password']);
        }

        $client->save();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client updated successfully.');
    }

    /**
     * Delete client
     */
    public function destroy(User $client)
    {
        if ($client->role !== 'client') {
            abort(404);
        }

        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client deleted successfully.');
    }

    /**
     * Regenerate API key for client
     */
    public function regenerateApiKey(User $client)
    {
        if ($client->role !== 'client') {
            abort(404);
        }

        $client->api_key = User::generateApiKey();
        $client->save();

        return redirect()->back()
            ->with('success', 'API Key regenerated: ' . $client->api_key);
    }
}
