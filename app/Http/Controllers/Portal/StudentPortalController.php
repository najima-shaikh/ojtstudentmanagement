<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Examination;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\ReportCard;
use App\Models\SchoolEvent;
use App\Models\StudyMaterial;
use App\Models\Timetable;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    private function currentStudent()
    {
        return auth()->user()->student()->with(['currentClass', 'currentDivision', 'currentAcademicYear', 'houseMemberships.house'])->firstOrFail();
    }

    public function dashboard()
    {
        $student = $this->currentStudent();
        $attTotal = Attendance::where('student_id', $student->id)->count();
        $attPresent = Attendance::where('student_id', $student->id)->whereIn('status', ['present', 'late'])->count();
        $attPct = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 0;

        $latestResult = ReportCard::with('examination')->where('student_id', $student->id)->latest('id')->first();
        $pendingHomework = Homework::where('school_class_id', $student->current_class_id)
            ->whereDate('due_date', '>=', now()->toDateString())
            ->with(['subject', 'submissions' => fn ($q) => $q->where('student_id', $student->id)])
            ->orderBy('due_date')->take(5)->get();

        $upcomingExams = Examination::whereDate('start_date', '>=', now()->toDateString())->orderBy('start_date')->take(4)->get();
        $notices = Announcement::whereIn('target_role', ['all', 'student'])->latest('id')->take(5)->get();
        $events = SchoolEvent::whereDate('start_date', '>=', now()->toDateString())->orderBy('start_date')->take(4)->get();

        return view('portals.student.dashboard', compact('student', 'attPct', 'attTotal', 'attPresent', 'latestResult', 'pendingHomework', 'upcomingExams', 'notices', 'events'));
    }

    public function attendance()
    {
        $student = $this->currentStudent();
        $attendances = Attendance::where('student_id', $student->id)->orderByDesc('date')->paginate(25);
        return view('portals.student.attendance', compact('student', 'attendances'));
    }

    public function results()
    {
        $student = $this->currentStudent();
        $reportCards = ReportCard::with(['examination', 'schoolClass', 'division'])->where('student_id', $student->id)->latest('id')->get();
        return view('portals.student.results', compact('student', 'reportCards'));
    }

    public function homework()
    {
        $student = $this->currentStudent();
        $homeworks = Homework::with(['subject', 'teacher', 'submissions' => fn ($q) => $q->where('student_id', $student->id)])
            ->where('school_class_id', $student->current_class_id)
            ->latest('id')->paginate(12);
        return view('portals.student.homework', compact('student', 'homeworks'));
    }

    public function submitHomework(Request $request, Homework $homework)
    {
        $student = $this->currentStudent();
        $data = $request->validate([
            'submission_text' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:5120'],
        ]);

        $path = $request->hasFile('file') ? $request->file('file')->store('submissions', 'public') : null;
        $isLate = now()->toDateString() > $homework->due_date->toDateString();

        HomeworkSubmission::updateOrCreate(
            ['homework_id' => $homework->id, 'student_id' => $student->id],
            [
                'submission_text' => $data['submission_text'] ?? null,
                'file_path' => $path,
                'submitted_at' => now(),
                'status' => $isLate ? 'late' : 'submitted',
            ]
        );

        return back()->with('success', 'Assignment submitted successfully.');
    }

    public function materials()
    {
        $student = $this->currentStudent();
        $materials = StudyMaterial::with(['subject', 'teacher'])
            ->where('school_class_id', $student->current_class_id)
            ->latest('id')->paginate(15);
        return view('portals.student.materials', compact('student', 'materials'));
    }

    public function timetable()
    {
        $student = $this->currentStudent();
        $slots = Timetable::with(['subject', 'teacher'])
            ->where('school_class_id', $student->current_class_id)
            ->where('division_id', $student->current_division_id)
            ->orderBy('period_number')->get()->groupBy('day_of_week');
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        return view('portals.student.timetable', compact('student', 'slots', 'days'));
    }

    public function fees()
    {
        $student = $this->currentStudent();
        $fees = $student->fees()->with(['feeStructure', 'payments'])->latest('id')->get();
        return view('portals.student.fees', compact('student', 'fees'));
    }
}
