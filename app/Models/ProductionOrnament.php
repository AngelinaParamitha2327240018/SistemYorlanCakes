<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrnament extends Model
{
    protected $fillable = ['order_id', 'name', 'qty', 'note'];

    protected $casts = [
        'qty' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
