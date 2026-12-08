<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $primaryKey = 'sales_id';
    protected $fillable = ['invoice_number', 'user_id', 'customer_name', 'total_amount', 'payment_method', 'sales_date', 'customer_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(SalesOrderItem::class, 'sales_id', 'sales_id');
    }

    public function customer()
    {
    return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }
}