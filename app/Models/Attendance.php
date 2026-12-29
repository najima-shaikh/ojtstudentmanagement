<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'academic_year_id', 'school_class_id', 'division_id', 'date', 'status', 'marked_by', 'method', 'remarks'];
    protected $casts = ['date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function division() { return $this->belongsTo(Division::class); }
    public function marker() { return $this->belongsTo(User::class, 'marked_by'); }
}
