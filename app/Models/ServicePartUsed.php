<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePartUsed extends Model
{
    protected $primaryKey = 'part_usage_id';
    protected $table = 'service_parts_used';
    protected $fillable = ['service_id', 'product_id', 'serial_id', 'qty', 'price'];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class, 'service_id', 'service_id');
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