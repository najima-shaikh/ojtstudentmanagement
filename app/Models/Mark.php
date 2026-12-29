<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = ['examination_id', 'exam_subject_id', 'student_id', 'written_marks', 'practical_marks', 'oral_marks', 'internal_marks', 'total_marks', 'percentage', 'grade', 'is_passed', 'remarks', 'entered_by'];
    protected $casts = ['is_passed' => 'boolean'];

    public function examination() { return $this->belongsTo(Examination::class); }
    public function examSubject() { return $this->belongsTo(ExamSubject::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
