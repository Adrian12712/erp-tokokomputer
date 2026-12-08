<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $primaryKey = 'service_id';
    protected $fillable = [
        'sttp_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'unit_description',
        'complaint',
        'status',
        'labor_fee',
        'total_fee',
        'customer_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function partsUsed()
    {
        return $this->hasMany(ServicePartUsed::class, 'service_id', 'service_id');
    }

    public function customer()
    {
    return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

}