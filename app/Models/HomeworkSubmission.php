<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeworkSubmission extends Model
{
    protected $fillable = ['homework_id', 'student_id', 'submission_text', 'file_path', 'submitted_at', 'status', 'marks_obtained', 'teacher_feedback', 'graded_by'];
    protected $casts = ['submitted_at' => 'datetime'];

    public function homework() { return $this->belongsTo(Homework::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
