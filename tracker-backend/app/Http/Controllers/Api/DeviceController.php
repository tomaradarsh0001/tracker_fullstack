<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'device_uid' => 'required|string',
            'child_name' => 'nullable|string',
            'phone_model' => 'required|string',
            'android_version' => 'required|string',
            'app_version' => 'required|string',
        ]);

        $device = Device::where('device_uid', $request->device_uid)->first();

        if (!$device) {

            $device = Device::create([
                'device_uid' => $request->device_uid,
                'child_name' => $request->child_name,
                'phone_model' => $request->phone_model,
                'android_version' => $request->android_version,
                'app_version' => $request->app_version,
                'api_token' => Str::random(80),
            ]);

        }

        return response()->json([
            'success' => true,
            'device_id' => $device->id,
            'api_token' => $device->api_token,
        ]);
    }
}