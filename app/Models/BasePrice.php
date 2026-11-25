<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasePrice extends Model
{
    protected $fillable = ['cake_base_id', 'cake_size_id', 'price'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function cakeBase()
    {
        return $this->belongsTo(CakeBase::class);
    }

    public function cakeSize()
    {
        return $this->belongsTo(CakeSize::class);
    }
}
