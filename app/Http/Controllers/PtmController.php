<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Models\ParentTeacherMeeting;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PtmController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = ParentTeacherMeeting::with(['student.currentClass', 'parent', 'teacher']);
        if ($user->hasRole('parent') && $user->parentProfile) {
            $query->where('parent_id', $user->parentProfile->id);
        } elseif ($user->hasRole('teacher') && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        $meetings = $query->latest('meeting_date')->paginate(12);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $parents = ParentProfile::orderBy('full_name')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();

        return view('modules.ptm.index', compact('meetings', 'students', 'parents', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'parent_id' => ['nullable', 'exists:parents,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'meeting_date' => ['required', 'date'],
            'meeting_time' => ['required'],
            'purpose' => ['required', 'string', 'max:255'],
        ]);

        $parentId = $data['parent_id'] ?? auth()->user()->parentProfile?->id ?? Student::find($data['student_id'])?->parents->first()?->id;
        if (!$parentId) {
            return back()->with('error', 'No parent profile linked to this student.');
        }

        ParentTeacherMeeting::create([
            'student_id' => $data['student_id'],
            'parent_id' => $parentId,
            'teacher_id' => $data['teacher_id'],
            'meeting_date' => $data['meeting_date'],
            'meeting_time' => $data['meeting_time'],
            'purpose' => $data['purpose'],
            'status' => auth()->user()->hasRole('parent') ? 'requested' : 'scheduled',
        ]);

        return back()->with('success', 'Parent-Teacher Meeting saved.');
    }

    public function updateStatus(Request $request, ParentTeacherMeeting $ptm)
    {
        $data = $request->validate([
            'status' => ['required', 'in:scheduled,completed,cancelled'],
            'teacher_remarks' => ['nullable', 'string'],
            'parent_feedback' => ['nullable', 'string'],
        ]);
        $ptm->update($data);
        return back()->with('success', 'PTM updated.');
    }
}
