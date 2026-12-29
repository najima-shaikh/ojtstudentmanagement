<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportVehicle extends Model
{
    protected $fillable = ['vehicle_number', 'vehicle_type', 'capacity', 'driver_name', 'driver_phone', 'driver_license', 'maintenance_due_date', 'is_active'];
    protected $casts = ['maintenance_due_date' => 'date', 'is_active' => 'boolean'];

    public function routes() { return $this->hasMany(TransportRoute::class); }
}
