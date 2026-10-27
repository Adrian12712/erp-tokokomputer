<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderItem extends Model
{
    protected $primaryKey = 'sales_item_id';
    protected $fillable = ['sales_id', 'product_id', 'serial_id', 'qty', 'sell_price'];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_id', 'sales_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function serial()
    {
        return $this->belongsTo(ProductSerial::class, 'serial_id', 'serial_id');
    }
}