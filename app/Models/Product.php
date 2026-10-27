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
        'min_stock', 
        'has_sn'
    ];

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    // TAMBAHKAN INI: Relasi ke Serial Number Unit (hasMany)
    public function serials()
    {
        return $this->hasMany(ProductSerial::class, 'product_id', 'product_id');
    }
}