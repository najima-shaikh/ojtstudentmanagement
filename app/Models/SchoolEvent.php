<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolEvent extends Model
{
    protected $fillable = ['title', 'event_type', 'start_date', 'end_date', 'venue', 'description', 'is_holiday', 'created_by'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_holiday' => 'boolean'];
}
