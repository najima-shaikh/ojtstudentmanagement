<?php

namespace App\Http\Controllers;

use App\Models\HostelAllocation;
use App\Models\HostelRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class HostelController extends Controller
{
    public function index()
    {
        $rooms = HostelRoom::all();
        $allocations = HostelAllocation::with(['student.currentClass', 'room'])->where('status', 'active')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.hostel.index', compact('rooms', 'allocations', 'students'));
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'hostel_name' => ['required', 'string', 'max:80'],
            'room_number' => ['required', 'string', 'max:20'],
            'room_type' => ['required', 'string', 'max:40'],
            'capacity' => ['required', 'integer', 'min:1'],
            'monthly_fee' => ['required', 'numeric', 'min:0'],
        ]);
        HostelRoom::create($data);
        return back()->with('success', 'Hostel room added.');
    }

    public function allocate(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'hostel_room_id' => ['required', 'exists:hostel_rooms,id'],
            'bed_number' => ['nullable', 'string', 'max:20'],
        ]);
        $room = HostelRoom::findOrFail($data['hostel_room_id']);
        if ($room->occupied_beds >= $room->capacity) {
            return back()->with('error', 'Selected room is full.');
        }
        HostelAllocation::create([
            'student_id' => $data['student_id'],
            'hostel_room_id' => $room->id,
            'bed_number' => $data['bed_number'] ?? null,
            'allocated_date' => now()->toDateString(),
            'status' => 'active',
        ]);
        $room->increment('occupied_beds');
        return back()->with('success', 'Hostel room allocated.');
    }
}
