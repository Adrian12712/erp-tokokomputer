<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationalExpense extends Model
{
    protected $table = 'operational_expenses';
    protected $primaryKey = 'expense_id';

    protected $fillable = [
        'expense_code',
        'user_id',
        'category',
        'description',
        'amount',
        'payment_method',
        'expense_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}