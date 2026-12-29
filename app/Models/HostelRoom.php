<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostelRoom extends Model
{
    protected $fillable = ['hostel_name', 'room_number', 'room_type', 'capacity', 'occupied_beds', 'monthly_fee'];

    public function allocations() { return $this->hasMany(HostelAllocation::class); }
}
