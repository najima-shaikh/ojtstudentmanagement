<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    protected $fillable = ['student_id', 'fee_structure_id', 'academic_year_id', 'scholarship_id', 'total_amount', 'discount_amount', 'fine_amount', 'paid_amount', 'due_date', 'status'];
    protected $casts = ['due_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function feeStructure() { return $this->belongsTo(FeeStructure::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function scholarship() { return $this->belongsTo(Scholarship::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function getBalanceAttribute(): float
    {
        return max(0, ($this->total_amount - $this->discount_amount + $this->fine_amount) - $this->paid_amount);
    }
}
