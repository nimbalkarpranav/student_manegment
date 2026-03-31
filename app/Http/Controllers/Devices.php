<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Devices extends Controller
{
 

public function devices() {
    return response()->json([
        'success' => true,
        'devices' => Device::where('user_id', Auth::id())->latest()->get()
    ]);
}

public function logoutDevice(Request $request) {

    $device = Device::where('id', $request->device_id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    \Laravel\Sanctum\PersonalAccessToken::find($device->token_id)?->delete();
    $device->delete();

    return response()->json([
        'success' => true,
        'message' => 'Device logged out'
    ]);
}

public function logoutAllDevices() {

    Device::where('user_id', Auth::id())->each(function ($device) {
        \Laravel\Sanctum\PersonalAccessToken::find($device->token_id)?->delete();
        $device->delete();
    });

    return response()->json([
        'success' => true,
        'message' => 'All devices logged out'
    ]);
}

}
