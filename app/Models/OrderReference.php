<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReference extends Model
{
    protected $fillable = ['order_id', 'path', 'thumbnail_path', 'caption'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
