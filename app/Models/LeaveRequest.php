<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = ['applicant_type', 'student_id', 'teacher_id', 'start_date', 'end_date', 'leave_category', 'reason', 'attachment_path', 'status', 'substitute_teacher_id', 'reviewed_by', 'review_remarks'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function substituteTeacher() { return $this->belongsTo(Teacher::class, 'substitute_teacher_id'); }
}
