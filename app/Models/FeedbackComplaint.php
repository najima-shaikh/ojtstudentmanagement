<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackComplaint extends Model
{
    protected $fillable = ['user_id', 'category', 'is_anonymous', 'subject', 'message', 'type', 'status', 'assigned_to', 'admin_response'];
    protected $casts = ['is_anonymous' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}
