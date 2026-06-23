<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryItem extends Model
{
    protected $fillable = [
        'item_type',
        'price',
    ];

    public function transaction()
    {
        return $this->hasMany(LaundryTransaction::class);
    }
}
