<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionQuota extends Model
{
    protected $fillable = ['date', 'capacity', 'used'];

    protected $casts = [
        'date' => 'date',
    ];

    public function remaining(): int
    {
        return max(0, $this->capacity - $this->used);
    }

    public function isFull(): bool
    {
        return $this->used >= $this->capacity;
    }
}
