<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = ['academic_year_id', 'school_class_id', 'fee_type', 'title', 'amount', 'due_date', 'is_recurring'];
    protected $casts = ['due_date' => 'date', 'is_recurring' => 'boolean'];

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
}
