<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CakeDesign extends Model
{
    protected $fillable = ['cake_base_id', 'design_name', 'design_image', 'description'];

    public function cakeBase()
    {
        return $this->belongsTo(CakeBase::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
