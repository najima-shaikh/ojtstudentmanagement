<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['student_fee_id', 'student_id', 'receipt_number', 'amount', 'payment_method', 'transaction_ref', 'payment_date', 'collected_by', 'remarks'];
    protected $casts = ['payment_date' => 'date'];

    public function studentFee() { return $this->belongsTo(StudentFee::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function collector() { return $this->belongsTo(User::class, 'collected_by'); }
}
