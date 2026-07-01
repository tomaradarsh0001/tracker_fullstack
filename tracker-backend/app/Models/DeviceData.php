<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceData extends Model
{
    use HasFactory;

    protected $table = 'devices';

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
        'last_latitude' => 'decimal:7',
        'last_longitude' => 'decimal:7',
    ];

    /**
     * Get the location histories for the device.
     */
    public function locationHistories()
    {
        return $this->hasMany(LocationHistory::class, 'device_id');
    }

    /**
     * Get the latest location of the device.
     */
    public function latestLocation()
    {
        return $this->hasOne(LocationHistory::class, 'device_id')->latest('recorded_at');
    }

    /**
     * Get device status text.
     */
    public function getStatusTextAttribute()
    {
        return $this->is_online ? 'Online' : 'Offline';
    }

    /**
     * Get device status icon.
     */
    public function getStatusIconAttribute()
    {
        return $this->is_online ? 'fas fa-wifi' : 'fas fa-power-off';
    }

    /**
     * Get device status color.
     */
    public function getStatusColorAttribute()
    {
        return $this->is_online ? 'success' : 'danger';
    }

    /**
     * Get device status badge class.
     */
    public function getStatusBadgeAttribute()
    {
        return $this->is_online ? 'bg-success' : 'bg-danger';
    }

    /**
     * Check if device is online.
     */
    public function isOnline()
    {
        return $this->is_online;
    }

    /**
     * Get formatted last seen.
     */
    public function getLastSeenFormattedAttribute()
    {
        return $this->last_seen ? $this->last_seen->diffForHumans() : 'Never';
    }
}