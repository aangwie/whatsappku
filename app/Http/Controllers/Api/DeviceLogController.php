<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeviceLogController extends Controller
{
    public function store(Request $request)
    {
        Log::info('Incoming Device Log Request', $request->all());
        $request->validate([
            'device_id' => 'required',
            'message' => 'required',
            'type' => 'nullable|string'
        ]);

        DeviceLog::create([
            'device_id' => $request->device_id,
            'message' => $request->message,
            'type' => $request->type ?? 'info',
        ]);

        return response()->json(['success' => true]);
    }
}
