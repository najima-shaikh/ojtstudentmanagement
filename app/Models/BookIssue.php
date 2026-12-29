<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookIssue extends Model
{
    protected $fillable = ['book_id', 'student_id', 'issued_by', 'issue_date', 'due_date', 'return_date', 'fine_amount', 'status'];
    protected $casts = ['issue_date' => 'date', 'due_date' => 'date', 'return_date' => 'date'];

    public function book() { return $this->belongsTo(Book::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
