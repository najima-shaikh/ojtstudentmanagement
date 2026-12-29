<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'content', 'target_role', 'school_class_id', 'published_at', 'created_by'];
    protected $casts = ['published_at' => 'datetime'];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
