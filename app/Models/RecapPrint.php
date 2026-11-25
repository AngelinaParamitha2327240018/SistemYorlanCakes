<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecapPrint extends Model
{
    protected $fillable = [
        'recap_date',
        'printed_by',
        'printed_at',
        'order_count',
        'version',
    ];

    protected $casts = [
        'recap_date' => 'date',
        'printed_at' => 'datetime',
        'order_count' => 'integer',
        'version' => 'integer',
    ];

    public function printer()
    {
        return $this->belongsTo(User::class, 'printed_by');
    }
}
