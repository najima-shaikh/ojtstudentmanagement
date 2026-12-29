<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $classId = $request->input('class_id', $classes->first()?->id);
        $divisionId = $request->input('division_id', $classes->firstWhere('id', $classId)?->divisions->first()?->id);
        $date = $request->input('date', now()->toDateString());

        $students = collect();
        $existing = collect();
        if ($classId && $divisionId) {
            $students = Student::where('current_class_id', $classId)
                ->where('current_division_id', $divisionId)
                ->where('status', 'active')
                ->orderBy('roll_number')
                ->get();

            $existing = Attendance::where('school_class_id', $classId)
                ->where('division_id', $divisionId)
                ->whereDate('date', $date)
                ->pluck('status', 'student_id');
        }

        $minPct = (float) SchoolSetting::getValue('min_attendance_percentage', 75);
        $lowAttendanceStudents = Student::where('status', 'active')
            ->withCount(['attendances as total_days', 'attendances as present_days' => fn ($q) => $q->whereIn('status', ['present', 'late'])])
            ->having('total_days', '>', 0)
            ->get()
            ->filter(fn ($s) => (($s->present_days / $s->total_days) * 100) < $minPct)
            ->take(10);

        $corrections = AttendanceCorrection::with(['student', 'attendance'])->where('status', 'pending')->latest()->get();

        return view('modules.attendance.index', compact(
            'classes', 'classId', 'divisionId', 'date', 'students', 'existing', 'lowAttendanceStudents', 'corrections', 'minPct'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:school_classes,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*' => ['in:present,absent,late,half_day'],
        ]);

        $year = AcademicYear::current();
        DB::transaction(function () use ($data, $year) {
            foreach ($data['attendance'] as $studentId => $status) {
                Attendance::updateOrCreate(
                    ['student_id' => $studentId, 'date' => $data['date']],
                    [
                        'academic_year_id' => $year->id,
                        'school_class_id' => $data['class_id'],
                        'division_id' => $data['division_id'],
                        'status' => $status,
                        'marked_by' => auth()->id(),
                        'method' => 'manual',
                    ]
                );

                if ($status === 'absent') {
                    $student = Student::with('parents')->find($studentId);
                    foreach ($student?->parents ?? [] as $parent) {
                        if ($parent->user_id) {
                            NotificationService::send(
                                $parent->user_id,
                                'Absence Alert',
                                "{$student->full_name} was marked absent on {$data['date']}.",
                                'warning'
                            );
                        }
                    }
                }
            }
        });

        return back()->with('success', 'Attendance saved for ' . $data['date']);
    }

    public function qrMark(Request $request)
    {
        $request->validate(['student_uid' => ['required', 'string']]);
        $student = Student::where('student_uid', $request->student_uid)->first();
        if (!$student) {
            return back()->with('error', 'No student found with UID: ' . $request->student_uid);
        }
        $year = AcademicYear::current();
        Attendance::updateOrCreate(
            ['student_id' => $student->id, 'date' => now()->toDateString()],
            [
                'academic_year_id' => $year->id,
                'school_class_id' => $student->current_class_id,
                'division_id' => $student->current_division_id,
                'status' => 'present',
                'marked_by' => auth()->id(),
                'method' => 'qr',
            ]
        );
        return back()->with('success', "QR Attendance marked Present for {$student->full_name} ({$student->student_uid}).");
    }

    public function reviewCorrection(Request $request, AttendanceCorrection $correction)
    {
        $request->validate(['status' => ['required', 'in:approved,rejected']]);
        $correction->update([
            'status' => $request->status,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);
        if ($request->status === 'approved') {
            $correction->attendance->update(['status' => $correction->requested_status]);
        }
        return back()->with('success', 'Correction request ' . $request->status . '.');
    }
}
