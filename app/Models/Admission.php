<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'application_number', 'academic_year_id', 'applying_class_id', 'student_name', 'dob', 'gender',
        'blood_group', 'previous_school', 'parent_name', 'parent_phone', 'parent_email', 'address',
        'photo_path', 'document_path', 'status', 'admission_fee_paid', 'remarks', 'reviewed_by',
    ];
    protected $casts = ['dob' => 'date'];

    public function applyingClass() { return $this->belongsTo(SchoolClass::class, 'applying_class_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
}
