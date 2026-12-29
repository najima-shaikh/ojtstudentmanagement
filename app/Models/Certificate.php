<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['certificate_number', 'student_id', 'certificate_type', 'purpose', 'status', 'issued_date', 'issued_by', 'verification_hash'];
    protected $casts = ['issued_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
