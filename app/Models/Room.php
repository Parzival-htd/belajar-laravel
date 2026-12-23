<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room_name',
        'building',
        'location',
        'capacity',
        'facilities',
        'status',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function roomRequests(): HasMany
    {
        return $this->hasMany(RoomRequest::class);
    }
}
