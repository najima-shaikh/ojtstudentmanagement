<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    protected $fillable = ['route_name', 'transport_vehicle_id', 'stops_json', 'monthly_fee'];
    protected $casts = ['stops_json' => 'array'];

    public function vehicle() { return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id'); }
    public function allocations() { return $this->hasMany(TransportAllocation::class); }
}
