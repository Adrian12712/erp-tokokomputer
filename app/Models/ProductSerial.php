<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSerial extends Model
{
    protected $primaryKey = 'serial_id';
    protected $fillable = ['product_id', 'serial_number', 'status'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function salesOrderItem()
    {
        return $this->hasOne(SalesOrderItem::class, 'serial_id', 'serial_id');
    }
}