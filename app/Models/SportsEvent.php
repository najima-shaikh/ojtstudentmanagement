<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportsEvent extends Model
{
    protected $fillable = ['title', 'sport_category', 'event_date', 'venue', 'house_based', 'coach_teacher_id', 'description', 'status'];
    protected $casts = ['event_date' => 'date', 'house_based' => 'boolean'];

    public function coach() { return $this->belongsTo(Teacher::class, 'coach_teacher_id'); }
    public function participants() { return $this->hasMany(SportsParticipant::class); }
}
