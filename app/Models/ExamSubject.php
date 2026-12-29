<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSubject extends Model
{
    protected $fillable = ['examination_id', 'school_class_id', 'subject_id', 'exam_date', 'start_time', 'end_time', 'room_number', 'invigilator_id', 'max_marks', 'passing_marks'];
    protected $casts = ['exam_date' => 'date'];

    public function examination() { return $this->belongsTo(Examination::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function invigilator() { return $this->belongsTo(Teacher::class, 'invigilator_id'); }
    public function marks() { return $this->hasMany(Mark::class); }
}
