<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'teacher_code', 'full_name', 'gender', 'dob', 'phone', 'email',
        'qualification', 'experience_years', 'joining_date', 'address', 'salary', 'photo', 'is_active',
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function attendances()
    {
        return $this->hasMany(TeacherAttendance::class);
    }

    public function leaves()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
