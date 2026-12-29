<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityParticipant;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type');
        $activities = Activity::with(['schoolClass', 'subject', 'teacher'])
            ->withCount('participants')
            ->when($type, fn ($q) => $q->where('activity_type', $type))
            ->latest('activity_date')->paginate(12)->withQueryString();

        $classes = SchoolClass::orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();

        return view('modules.activities.index', compact('activities', 'classes', 'subjects', 'teachers', 'students', 'type'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'activity_type' => ['required', 'in:curricular,co_curricular'],
            'category' => ['required', 'string', 'max:80'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'activity_date' => ['required', 'date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
        Activity::create($data);
        return back()->with('success', 'Activity created.');
    }

    public function addParticipant(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'position' => ['nullable', 'string', 'max:40'],
            'marks_or_score' => ['nullable', 'string', 'max:40'],
        ]);
        ActivityParticipant::updateOrCreate(
            ['activity_id' => $activity->id, 'student_id' => $data['student_id']],
            ['position' => $data['position'] ?? null, 'marks_or_score' => $data['marks_or_score'] ?? null]
        );
        return back()->with('success', 'Participant recorded.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return back()->with('success', 'Activity deleted.');
    }
}
