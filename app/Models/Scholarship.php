<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = ['name', 'discount_type', 'discount_value', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
