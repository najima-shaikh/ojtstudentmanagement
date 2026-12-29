<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportsParticipant extends Model
{
    protected $fillable = ['sports_event_id', 'student_id', 'house_id', 'team_name', 'score', 'position', 'attendance_status'];

    public function sportsEvent() { return $this->belongsTo(SportsEvent::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function house() { return $this->belongsTo(House::class); }
}
