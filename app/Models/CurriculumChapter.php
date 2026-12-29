<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumChapter extends Model
{
    protected $fillable = ['academic_year_id', 'school_class_id', 'subject_id', 'teacher_id', 'chapter_number', 'title', 'learning_objectives', 'topics', 'status', 'completion_percentage', 'completed_at'];
    protected $casts = ['completed_at' => 'date'];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
}
