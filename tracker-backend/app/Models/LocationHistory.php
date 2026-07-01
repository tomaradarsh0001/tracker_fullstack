<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationHistory extends Model
{

    protected $fillable = [
        'device_id',
        'latitude',
        'longitude',
        'battery',
        'speed',
        'recorded_at',
    ];


    protected $casts = [
        'recorded_at'=>'datetime'
    ];

}