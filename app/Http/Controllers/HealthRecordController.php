<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class HealthRecordController extends Controller
{
    public function index()
    {
        $records = HealthRecord::with('student.currentClass')->latest('id')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.health.index', compact('records', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'height_cm' => ['nullable', 'numeric', 'min:50', 'max:250'],
            'weight_kg' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'allergies' => ['nullable', 'string'],
            'medical_conditions' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string', 'max:30'],
            'doctor_notes' => ['nullable', 'string'],
            'last_checkup_date' => ['nullable', 'date'],
        ]);
        HealthRecord::updateOrCreate(['student_id' => $data['student_id']], $data);
        return back()->with('success', 'Health record saved.');
    }
}
