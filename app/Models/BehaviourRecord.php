<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviourRecord extends Model
{
    protected $fillable = ['student_id', 'recorded_by', 'record_type', 'incident_date', 'title', 'description', 'action_taken', 'parent_notified'];
    protected $casts = ['incident_date' => 'date', 'parent_notified' => 'boolean'];

    public function student() { return $this->belongsTo(Student::class); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
