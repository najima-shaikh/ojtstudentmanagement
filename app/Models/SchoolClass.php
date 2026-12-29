<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'school_classes';
    protected $fillable = ['name', 'numeric_level', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function divisions()
    {
        return $this->hasMany(Division::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subjects')->withPivot(['is_mandatory', 'max_marks', 'passing_marks'])->withTimestamps();
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'current_class_id');
    }
}
