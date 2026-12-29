<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with(['divisions', 'subjects'])
            ->withCount('students')
            ->orderBy('numeric_level')
            ->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        return view('modules.academics.classes', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:school_classes,name'],
            'numeric_level' => ['required', 'integer', 'min:1', 'max:12', 'unique:school_classes,numeric_level'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        SchoolClass::create($data);
        return back()->with('success', 'Class added successfully.');
    }

    public function storeDivision(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'name' => ['required', 'string', 'max:20'],
            'capacity' => ['required', 'integer', 'min:1', 'max:150'],
            'room_number' => ['nullable', 'string', 'max:30'],
        ]);
        Division::updateOrCreate(
            ['school_class_id' => $data['school_class_id'], 'name' => strtoupper($data['name'])],
            ['capacity' => $data['capacity'], 'room_number' => $data['room_number']]
        );
        return back()->with('success', 'Division saved successfully.');
    }

    public function destroyDivision(Division $division)
    {
        $division->delete();
        return back()->with('success', 'Division deleted.');
    }

    public function syncSubjects(Request $request, SchoolClass $schoolClass)
    {
        $request->validate(['subject_ids' => ['array']]);
        $sync = [];
        foreach ($request->input('subject_ids', []) as $id) {
            $sync[$id] = ['is_mandatory' => true, 'max_marks' => 100, 'passing_marks' => 35];
        }
        $schoolClass->subjects()->sync($sync);
        return back()->with('success', 'Subjects updated for ' . $schoolClass->name);
    }
}
