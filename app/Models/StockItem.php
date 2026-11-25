<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    protected $fillable = [
        'product_id',
        'rack_id',
        'quantity',
        'batch_number',
        'expiry_date',
        'received_date',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'received_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function rack()
    {
        return $this->belongsTo(WarehouseRack::class, 'rack_id');
    }
}
