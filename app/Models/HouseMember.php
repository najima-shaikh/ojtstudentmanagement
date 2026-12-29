<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseMember extends Model
{
    protected $fillable = ['house_id', 'student_id', 'academic_year_id'];

    public function house() { return $this->belongsTo(House::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
