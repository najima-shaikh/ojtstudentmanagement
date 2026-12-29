<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $defaultClass = $classes->firstWhere('numeric_level', 8) ?? $classes->first();
        $classId = $request->input('class_id', $defaultClass?->id);
        $selectedClass = $classes->firstWhere('id', (int) $classId) ?? $defaultClass;

        $divisionId = $request->input('division_id');
        if (!$divisionId || !$selectedClass?->divisions->contains('id', (int) $divisionId)) {
            $divisionId = $selectedClass?->divisions->first()?->id;
        }

        $viewMode = $request->input('mode', 'class');
        $teacherId = $request->input('teacher_id');
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();
        if ($viewMode === 'teacher' && !$teacherId) {
            $teacherId = auth()->user()->teacher?->id ?? $teachers->first()?->id;
        }

        $query = Timetable::with(['subject', 'teacher', 'schoolClass', 'division']);
        if ($viewMode === 'teacher' && $teacherId) {
            $query->where('teacher_id', $teacherId);
        } else {
            $query->where('school_class_id', $selectedClass?->id)
                ->where('division_id', $divisionId);
        }

        $allSlots = $query->orderBy('period_number')->get();

        // Build Matrix: period_number => [day_of_week => slot]
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $periods = $allSlots->pluck('period_number')->unique()->sort()->values();
        if ($periods->isEmpty()) {
            $periods = collect([1, 2, 3, 4, 5, 6]);
        }

        $matrix = [];
        $periodTimes = [];
        foreach ($allSlots as $slot) {
            $matrix[$slot->period_number][$slot->day_of_week] = $slot;
            if (!isset($periodTimes[$slot->period_number])) {
                $periodTimes[$slot->period_number] = substr($slot->start_time, 0, 5) . ' - ' . substr($slot->end_time, 0, 5);
            }
        }

        $subjects = Subject::orderBy('name')->get();
        $selectedTeacher = $teacherId ? $teachers->firstWhere('id', (int) $teacherId) : null;

        return view('modules.timetable.index', compact(
            'classes', 'selectedClass', 'classId', 'divisionId',
            'viewMode', 'teacherId', 'selectedTeacher',
            'matrix', 'periodTimes', 'periods', 'days', 'subjects', 'teachers'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'day_of_week' => ['required', 'in:monday,tuesday,wednesday,thursday,friday,saturday'],
            'period_number' => ['required', 'integer', 'min:1', 'max:12'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'is_break' => ['nullable', 'boolean'],
        ]);

        // Conflict Detection for Teacher
        if (!empty($data['teacher_id']) && !$request->boolean('is_break')) {
            $conflict = Timetable::where('teacher_id', $data['teacher_id'])
                ->where('day_of_week', $data['day_of_week'])
                ->where('period_number', $data['period_number'])
                ->where(fn ($q) => $q->where('school_class_id', '!=', $data['school_class_id'])
                    ->orWhere('division_id', '!=', $data['division_id']))
                ->with(['schoolClass', 'division'])
                ->first();
            if ($conflict) {
                $where = ($conflict->schoolClass->name ?? '') . ' ' . ($conflict->division->name ?? '');
                return back()->with('error', "Timetable Conflict: This teacher is already scheduled for Period {$data['period_number']} on " . ucfirst($data['day_of_week']) . " in {$where}.");
            }
        }

        $year = AcademicYear::current();
        Timetable::updateOrCreate(
            [
                'academic_year_id' => $year->id,
                'school_class_id' => $data['school_class_id'],
                'division_id' => $data['division_id'],
                'day_of_week' => $data['day_of_week'],
                'period_number' => $data['period_number'],
            ],
            [
                'subject_id' => $request->boolean('is_break') ? null : ($data['subject_id'] ?? null),
                'teacher_id' => $request->boolean('is_break') ? null : ($data['teacher_id'] ?? null),
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'room_number' => $data['room_number'] ?? null,
                'is_break' => $request->boolean('is_break'),
            ]
        );

        return back()->with('success', 'Timetable period saved for ' . ucfirst($data['day_of_week']) . " Period {$data['period_number']}.");
    }

    public function exportPdf(Request $request)
    {
        $classId = $request->input('class_id');
        $divisionId = $request->input('division_id');
        $schoolClass = SchoolClass::with('divisions')->findOrFail($classId);
        $division = $schoolClass->divisions->firstWhere('id', (int) $divisionId) ?? $schoolClass->divisions->first();

        $allSlots = Timetable::with(['subject', 'teacher'])
            ->where('school_class_id', $schoolClass->id)
            ->where('division_id', $division?->id)
            ->orderBy('period_number')
            ->get();

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $periods = $allSlots->pluck('period_number')->unique()->sort()->values();
        $matrix = [];
        $periodTimes = [];
        foreach ($allSlots as $slot) {
            $matrix[$slot->period_number][$slot->day_of_week] = $slot;
            if (!isset($periodTimes[$slot->period_number])) {
                $periodTimes[$slot->period_number] = substr($slot->start_time, 0, 5) . ' - ' . substr($slot->end_time, 0, 5);
            }
        }

        $pdf = Pdf::loadView('pdf.timetable', compact('schoolClass', 'division', 'days', 'periods', 'matrix', 'periodTimes'))
            ->setPaper('a4', 'landscape');
        return $pdf->download("Timetable-{$schoolClass->name}-{$division?->name}.pdf");
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return back()->with('success', 'Timetable slot removed.');
    }
}
