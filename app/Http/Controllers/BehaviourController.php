<?php

namespace App\Http\Controllers;

use App\Models\BehaviourRecord;
use App\Models\Student;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class BehaviourController extends Controller
{
    public function index()
    {
        $records = BehaviourRecord::with(['student.currentClass', 'recorder'])->latest('incident_date')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.behaviour.index', compact('records', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'record_type' => ['required', 'in:positive,disciplinary,counselling'],
            'incident_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'action_taken' => ['nullable', 'string'],
            'parent_notified' => ['nullable', 'boolean'],
        ]);
        $data['recorded_by'] = auth()->id();
        $data['parent_notified'] = $request->boolean('parent_notified');
        BehaviourRecord::create($data);

        if ($data['parent_notified']) {
            $student = Student::with('parents')->find($data['student_id']);
            foreach ($student?->parents ?? [] as $p) {
                if ($p->user_id) {
                    NotificationService::send($p->user_id, 'Behaviour Note: ' . $student->full_name, $data['title'], 'info');
                }
            }
        }
        return back()->with('success', 'Behaviour record saved.');
    }
}
