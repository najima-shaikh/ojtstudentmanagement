<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    protected $fillable = ['academic_year_id', 'name', 'exam_type', 'start_date', 'end_date', 'instructions', 'is_published'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_published' => 'boolean'];

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function examSubjects() { return $this->hasMany(ExamSubject::class); }
    public function marks() { return $this->hasMany(Mark::class); }
    public function reportCards() { return $this->hasMany(ReportCard::class); }
}
