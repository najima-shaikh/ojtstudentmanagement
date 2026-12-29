<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    protected $fillable = ['examination_id', 'student_id', 'academic_year_id', 'school_class_id', 'division_id', 'total_max_marks', 'total_obtained_marks', 'percentage', 'grade', 'rank', 'attendance_percentage', 'result_status', 'teacher_remarks', 'generated_at'];
    protected $casts = ['generated_at' => 'datetime'];

    public function examination() { return $this->belongsTo(Examination::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
}
