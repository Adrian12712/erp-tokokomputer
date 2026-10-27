<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'setting_id';
    protected $fillable = ['store_name', 'phone', 'email', 'address', 'receipt_footer'];
}