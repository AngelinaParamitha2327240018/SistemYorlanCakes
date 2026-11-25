<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DesignSample extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'image_path', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
