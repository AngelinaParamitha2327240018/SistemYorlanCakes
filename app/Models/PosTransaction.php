<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosTransaction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'transaction_number',
        'cashier_id',
        'customer_name',
        'payment_method',
        'subtotal',
        'discount',
        'total',
        'amount_paid',
        'change_amount',
        'notes',
        'printed_at',
        'created_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'printed_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(PosTransactionItem::class, 'transaction_id');
    }
}
