<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'category', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subjects')->withPivot(['is_mandatory', 'max_marks', 'passing_marks'])->withTimestamps();
    }
}
