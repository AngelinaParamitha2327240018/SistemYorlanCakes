<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseRack extends Model
{
    protected $table = 'warehouses_racks';

    protected $fillable = [
        'rack_code',
        'rack_name',
        'location_description',
        'capacity',
    ];

    public function stockItems()
    {
        return $this->hasMany(StockItem::class, 'rack_id');
    }

    public function currentQuantity(): int
    {
        return (int) $this->stockItems()->sum('quantity');
    }
}
