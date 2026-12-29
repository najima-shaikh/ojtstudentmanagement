<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAssignment extends Model
{
    protected $fillable = [
        'teacher_id', 'academic_year_id', 'school_class_id', 'division_id', 'subject_id', 'is_class_teacher',
    ];

    protected $casts = ['is_class_teacher' => 'boolean'];

    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
}
