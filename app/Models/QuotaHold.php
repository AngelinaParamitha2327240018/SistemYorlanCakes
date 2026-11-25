<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotaHold extends Model
{
    public const STATUS_HELD      = 'held';
    public const STATUS_PERMANENT = 'permanent';
    public const STATUS_RELEASED  = 'released';

    protected $fillable = [
        'order_id',
        'quota_date',
        'points',
        'status',
        'held_at',
        'released_at',
    ];

    protected $casts = [
        'quota_date' => 'date',
        'points' => 'integer',
        'held_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
