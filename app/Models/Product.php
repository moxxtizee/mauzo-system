<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'buying_price', 'selling_price', 'stock', 'opening_stock'];

    public function getOpeningValueAttribute()
    {
        return $this->buying_price * $this->opening_stock;
    }

    public function getCurrentStockValueAttribute()
    {
        return $this->buying_price * $this->stock;
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
