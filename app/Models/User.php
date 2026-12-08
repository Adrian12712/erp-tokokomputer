<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'employee_code',
        'username',
        'full_name',
        'password',
        'role_code',
        'position',
        'phone',
        'base_salary',
        'commission_rate',
        'join_date',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'base_salary' => 'decimal:2',
            'commission_rate' => 'decimal:2',
            'join_date' => 'date',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_code', 'role_code');
    }

    public function attendances()
    {
        return $this->hasMany(EmployeeAttendance::class, 'user_id', 'user_id');
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class, 'user_id', 'user_id');
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'user_id', 'user_id');
    }
}