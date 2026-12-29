<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityParticipant extends Model
{
    protected $fillable = ['activity_id', 'student_id', 'position', 'marks_or_score', 'remarks', 'certificate_issued'];
    protected $casts = ['certificate_issued' => 'boolean'];

    public function activity() { return $this->belongsTo(Activity::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
