<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraBed extends Model
{
    protected $fillable = [
        'customer_id',
        'date', 
        'request_time',
        'quantity'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
