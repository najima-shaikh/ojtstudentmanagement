<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    protected $fillable = ['name', 'color_code', 'motto', 'house_teacher_id', 'captain_student_id', 'points'];

    public function houseTeacher() { return $this->belongsTo(Teacher::class, 'house_teacher_id'); }
    public function captain() { return $this->belongsTo(Student::class, 'captain_student_id'); }
    public function members() { return $this->hasMany(HouseMember::class); }
    public function pointLogs() { return $this->hasMany(HousePoint::class); }
}
