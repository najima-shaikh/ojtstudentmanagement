<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceCorrection extends Model
{
    protected $fillable = ['attendance_id', 'student_id', 'requested_by', 'requested_status', 'reason', 'status', 'reviewed_by', 'reviewed_at'];
    protected $casts = ['reviewed_at' => 'datetime'];

    public function attendance() { return $this->belongsTo(Attendance::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
}
