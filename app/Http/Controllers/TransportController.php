<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\TransportAllocation;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function index()
    {
        $vehicles = TransportVehicle::withCount('routes')->get();
        $routes = TransportRoute::with('vehicle')->withCount('allocations')->get();
        $allocations = TransportAllocation::with(['student.currentClass', 'route'])->latest('id')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.transport.index', compact('vehicles', 'routes', 'allocations', 'students'));
    }

    public function storeVehicle(Request $request)
    {
        $data = $request->validate([
            'vehicle_number' => ['required', 'string', 'max:30', 'unique:transport_vehicles,vehicle_number'],
            'vehicle_type' => ['required', 'string', 'max:40'],
            'capacity' => ['required', 'integer', 'min:1'],
            'driver_name' => ['required', 'string', 'max:255'],
            'driver_phone' => ['required', 'string', 'max:20'],
            'maintenance_due_date' => ['nullable', 'date'],
        ]);
        TransportVehicle::create($data);
        return back()->with('success', 'Vehicle added.');
    }

    public function storeRoute(Request $request)
    {
        $data = $request->validate([
            'route_name' => ['required', 'string', 'max:255'],
            'transport_vehicle_id' => ['nullable', 'exists:transport_vehicles,id'],
            'stops' => ['required', 'string'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
        ]);
        TransportRoute::create([
            'route_name' => $data['route_name'],
            'transport_vehicle_id' => $data['transport_vehicle_id'] ?? null,
            'stops_json' => array_map('trim', explode(',', $data['stops'])),
            'monthly_fee' => $data['monthly_fee'],
        ]);
        return back()->with('success', 'Transport route created.');
    }

    public function allocate(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'transport_route_id' => ['required', 'exists:transport_routes,id'],
            'stop_name' => ['required', 'string', 'max:100'],
            'pickup_time' => ['nullable'],
        ]);
        TransportAllocation::updateOrCreate(['student_id' => $data['student_id']], $data);
        return back()->with('success', 'Student allocated to transport route.');
    }
}
