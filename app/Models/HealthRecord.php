<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    protected $fillable = ['student_id', 'blood_group', 'height_cm', 'weight_kg', 'allergies', 'medical_conditions', 'emergency_contact', 'doctor_notes', 'last_checkup_date'];
    protected $casts = ['last_checkup_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
