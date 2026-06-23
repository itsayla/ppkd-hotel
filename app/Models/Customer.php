<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email', 
        'phone', 
        'address', 
        'birth_date', 
        'gender', 
    ];

    public function reservations() 
    {
        return $this->hasMany(Reservation::class);
    }

    public function extraBeds()
    {
        return $this->hasMany(ExtraBed::class);
    }
}
