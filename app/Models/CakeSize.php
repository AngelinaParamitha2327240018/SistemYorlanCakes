<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CakeSize extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'diameter_cm', 'is_active'];

    protected $casts = [
        'diameter_cm' => 'integer',
        'is_active' => 'boolean',
    ];

    public function basePrices()
    {
        return $this->hasMany(BasePrice::class);
    }
}
