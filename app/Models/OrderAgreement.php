<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAgreement extends Model
{
    protected $fillable = [
        'order_id',
        'price_offer_id',
        'snapshot_json',
        'agreed_at',
        'ip_address',
    ];

    protected $casts = [
        'snapshot_json' => 'array',
        'agreed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function priceOffer()
    {
        return $this->belongsTo(PriceOffer::class);
    }
}
