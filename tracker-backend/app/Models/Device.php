<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'device_uid',
        'child_name',
        'phone_model',
        'android_version',
        'app_version',
        'last_latitude',
        'last_longitude',
        'last_seen',
        'is_online',
        'api_token',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'is_online' => 'boolean',
    ];

    public function locationHistories()
{
    return $this->hasMany(LocationHistory::class);
}
}