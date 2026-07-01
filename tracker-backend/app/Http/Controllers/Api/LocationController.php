<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\LocationHistory;


class LocationController extends Controller
{

    public function store(Request $request)
    {


        // get token from header

        $token = $request->bearerToken();


        if(!$token){

            return response()->json([
                'message'=>'Token missing'
            ],401);

        }



        // find device

        $device = Device::where(
            'api_token',
            $token
        )->first();



        if(!$device){

            return response()->json([
                'message'=>'Invalid token'
            ],401);

        }



        // validate location data


        $request->validate([

            'latitude'=>'required',
            'longitude'=>'required',
            'battery'=>'nullable|integer',
            'speed'=>'nullable',
            'recorded_at'=>'required'

        ]);




        // save history


        LocationHistory::create([

            'device_id'=>$device->id,

            'latitude'=>$request->latitude,

            'longitude'=>$request->longitude,

            'battery'=>$request->battery,

            'speed'=>$request->speed,

            'recorded_at'=>$request->recorded_at

        ]);





        // update current location


        $device->update([

            'last_latitude'=>$request->latitude,

            'last_longitude'=>$request->longitude,

            'last_seen'=>now(),

            'is_online'=>true

        ]);




        return response()->json([

            'success'=>true,

            'message'=>'Location updated'

        ]);

    }

}