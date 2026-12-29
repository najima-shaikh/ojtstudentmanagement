<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportAllocation extends Model
{
    protected $fillable = ['student_id', 'transport_route_id', 'stop_name', 'pickup_time', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function student() { return $this->belongsTo(Student::class); }
    public function route() { return $this->belongsTo(TransportRoute::class, 'transport_route_id'); }
}
