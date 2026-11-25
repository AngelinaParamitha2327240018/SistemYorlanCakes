<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CakeHeight extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'extra_cost'];

    protected $casts = [
        'extra_cost' => 'decimal:2',
    ];
}
