<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['student_id', 'title', 'category', 'award_level', 'award_date', 'certificate_path', 'description'];
    protected $casts = ['award_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
