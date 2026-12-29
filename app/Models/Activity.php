<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['title', 'activity_type', 'category', 'school_class_id', 'division_id', 'subject_id', 'teacher_id', 'activity_date', 'venue', 'description', 'status'];
    protected $casts = ['activity_date' => 'date'];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function participants() { return $this->hasMany(ActivityParticipant::class); }
}
