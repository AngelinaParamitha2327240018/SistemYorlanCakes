<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceOffer extends Model
{
    public const STATUS_SENT     = 'sent';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'order_id',
        'cake_price',
        'ornament_cost',
        'total',
        'complexity_points',
        'status',
        'sent_by',
        'sent_at',
        'answered_at',
    ];

    protected $casts = [
        'cake_price' => 'decimal:2',
        'ornament_cost' => 'decimal:2',
        'total' => 'decimal:2',
        'complexity_points' => 'integer',
        'sent_at' => 'datetime',
        'answered_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
