<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceData;
use App\Models\LocationHistory;
use Illuminate\Http\Request;

class DeviceDataController extends Controller
{
    /**
     * Display a listing of devices.
     */
    public function index()
    {
        $devices = DeviceData::with('latestLocation')->get();
        
        // Statistics
        $totalDevices = $devices->count();
        $onlineDevices = $devices->where('is_online', true)->count();
        $offlineDevices = $totalDevices - $onlineDevices;
        $activeToday = $devices->filter(function($device) { 
            return $device->last_seen && $device->last_seen->diffInDays(now()) == 0; 
        })->count();

        return view('admin.devices.index', compact('devices', 'totalDevices', 'onlineDevices', 'offlineDevices', 'activeToday'));
    }

    /**
     * Display the specified device.
     */
    public function show(DeviceData $device)
    {
        $locations = $device->locationHistories()
            ->orderBy('recorded_at', 'desc')
            ->paginate(20);
        
        return view('admin.devices.show', compact('device', 'locations'));
    }

    /**
     * Get device location history for AJAX requests.
     */
    public function getLocations(DeviceData $device)
    {
        $locations = $device->locationHistories()
            ->orderBy('recorded_at', 'desc')
            ->limit(100)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $locations
        ]);
    }

    /**
     * Get device statistics for dashboard.
     */
    public function stats()
    {
        $totalDevices = DeviceData::count();
        $onlineDevices = DeviceData::where('is_online', true)->count();
        $offlineDevices = $totalDevices - $onlineDevices;
        $activeToday = DeviceData::where('last_seen', '>=', now()->subDay())->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $totalDevices,
                'online' => $onlineDevices,
                'offline' => $offlineDevices,
                'active_today' => $activeToday,
            ]
        ]);
    }

    /**
     * Update device online status.
     */
    public function updateStatus(Request $request, DeviceData $device)
    {
        $validated = $request->validate([
            'is_online' => 'required|boolean',
            'last_seen' => 'nullable|date',
        ]);

        $device->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Device status updated successfully'
        ]);
    }
}