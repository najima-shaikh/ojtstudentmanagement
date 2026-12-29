<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = ['academic_year_id', 'school_class_id', 'division_id', 'subject_id', 'teacher_id', 'day_of_week', 'period_number', 'start_time', 'end_time', 'room_number', 'is_break'];
    protected $casts = ['is_break' => 'boolean'];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
}
