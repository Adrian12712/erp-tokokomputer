<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'customer_code',
        'name',
        'phone',
        'email',
        'address',
        'segment',
        'notes',
    ];

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class, 'customer_id', 'customer_id');
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'customer_id', 'customer_id');
    }
}