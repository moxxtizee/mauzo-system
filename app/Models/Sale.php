<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'total_price', 'profit'];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($sale) {
            $product = $sale->product;
            
            // Auto Calculate
            $sale->total_price = $product->selling_price * $sale->quantity;
            $sale->profit = ($product->selling_price - $product->buying_price) * $sale->quantity;

            // Reduce Stock
            $product->decrement('stock', $sale->quantity);
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
