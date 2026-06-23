<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryTransaction extends Model
{
    protected $fillable = [
        'reservation_id',
        'laundry_item_id',
        'quantity',
        'total',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function laundryItem()
    {
        return $this->belongsTo(LaundryItem::class);
    }
}
