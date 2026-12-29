<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousePoint extends Model
{
    protected $fillable = ['house_id', 'points', 'reason', 'category', 'awarded_by', 'awarded_date'];
    protected $casts = ['awarded_date' => 'date'];

    public function house() { return $this->belongsTo(House::class); }
}
