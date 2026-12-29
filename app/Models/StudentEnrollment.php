<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    protected $fillable = ['student_id', 'academic_year_id', 'school_class_id', 'division_id', 'roll_number', 'status', 'remarks'];

    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
}
