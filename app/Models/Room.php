<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_number', 
        'room_type_id', 
        'status', 
        'price'
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
