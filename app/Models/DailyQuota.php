<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyQuota extends Model
{
    protected $fillable = ['quota_date', 'capacity_points'];

    protected $casts = [
        'quota_date' => 'date',
        'capacity_points' => 'integer',
    ];

    public function holds()
    {
        return $this->hasMany(QuotaHold::class, 'quota_date', 'quota_date');
    }

    public function getUsedPointsAttribute(): int
    {
        return (int) QuotaHold::where('quota_date', $this->quota_date)
            ->whereIn('status', [QuotaHold::STATUS_HELD, QuotaHold::STATUS_PERMANENT])
            ->sum('points');
    }

    public function getRemainingPointsAttribute(): int
    {
        return max(0, $this->capacity_points - $this->used_points);
    }

    public function isFull(): bool
    {
        return $this->remaining_points <= 0;
    }
}
