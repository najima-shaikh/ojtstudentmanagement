<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $table = 'homework';
    protected $fillable = ['academic_year_id', 'school_class_id', 'division_id', 'subject_id', 'teacher_id', 'title', 'description', 'due_date', 'max_marks', 'attachment_path'];
    protected $casts = ['due_date' => 'date'];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function submissions() { return $this->hasMany(HomeworkSubmission::class); }
}
