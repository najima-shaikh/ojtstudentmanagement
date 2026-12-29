<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Teacher;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = LeaveRequest::with(['student.currentClass', 'teacher', 'substituteTeacher']);

        if ($user->hasRole('student') && $user->student) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->hasRole('teacher') && $user->teacher) {
            $query->where(fn ($q) => $q->where('teacher_id', $user->teacher->id)->orWhere('applicant_type', 'student'));
        }

        $leaves = $query->latest('id')->paginate(15);
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();
        return view('modules.leaves.index', compact('leaves', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'leave_category' => ['required', 'string', 'max:50'],
            'reason' => ['required', 'string'],
        ]);

        $user = auth()->user();
        $payload = [
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'leave_category' => $data['leave_category'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ];

        if ($user->student) {
            $payload['applicant_type'] = 'student';
            $payload['student_id'] = $user->student->id;
        } elseif ($user->teacher) {
            $payload['applicant_type'] = 'teacher';
            $payload['teacher_id'] = $user->teacher->id;
        } else {
            return back()->with('error', 'Only students or teachers can submit leave applications here.');
        }

        LeaveRequest::create($payload);
        return back()->with('success', 'Leave request submitted.');
    }

    public function review(Request $request, LeaveRequest $leave)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'substitute_teacher_id' => ['nullable', 'exists:teachers,id'],
            'review_remarks' => ['nullable', 'string'],
        ]);

        $leave->update([
            'status' => $data['status'],
            'substitute_teacher_id' => $data['substitute_teacher_id'] ?? null,
            'review_remarks' => $data['review_remarks'] ?? null,
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Leave request ' . $data['status'] . '.');
    }
}
