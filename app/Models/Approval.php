<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $primaryKey = 'approval_id';
    protected $fillable = ['type', 'requester_name', 'reference_code', 'description', 'status'];
}