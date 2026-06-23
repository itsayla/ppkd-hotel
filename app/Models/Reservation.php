<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'customer_id',
        'room_id',
        'check_in',
        'check_out',
        'status',
        'total'
    ];
    
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasOne(Payment::class);
    }

    public function LaundryTransaction()
    {
        return $this->hasMany(LaundryTransaction::class);
    }

}
