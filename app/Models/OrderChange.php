<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderChange extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'summary',
        'old_value_json',
        'new_value_json',
        'changed_by',
        'changed_at',
    ];

    protected $casts = [
        'old_value_json' => 'array',
        'new_value_json' => 'array',
        'changed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
