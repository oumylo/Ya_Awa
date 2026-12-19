<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderEvent extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['status', 'label', 'created_at'];
}
