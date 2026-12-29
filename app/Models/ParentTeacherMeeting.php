<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentTeacherMeeting extends Model
{
    protected $fillable = ['student_id', 'parent_id', 'teacher_id', 'meeting_date', 'meeting_time', 'purpose', 'status', 'teacher_remarks', 'parent_feedback'];
    protected $casts = ['meeting_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function parent() { return $this->belongsTo(ParentProfile::class, 'parent_id'); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
}
