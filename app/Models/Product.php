<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id';
    protected $fillable = [
        'category_id',
        'product_code',
        'product_name',
        'buy_price',
        'sell_price',
        'stock',
        'min_stock',
        'has_sn',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function serials()
    {
        return $this->hasMany(ProductSerial::class, 'product_id', 'product_id');
    }

    public function getCurrentStockAttribute(): int
    {
        if ($this->has_sn) {
            return $this->serials()->where('status', 'Available')->count();
        }

        return (int) $this->stock;
    }
}