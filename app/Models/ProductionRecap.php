<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionRecap extends Model
{
    protected $table = 'production_recap';

    protected $fillable = [
        'order_id',
        'ornaments_needed',
        'printed_at',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
