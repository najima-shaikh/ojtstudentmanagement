<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Examination;
use App\Models\GradingRule;
use App\Models\Mark;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $examinations = Examination::latest('start_date')->get();
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $examId = $request->input('examination_id', $examinations->first()?->id);
        $classId = $request->input('class_id');

        $query = ReportCard::with(['student', 'examination', 'schoolClass', 'division'])
            ->when($examId, fn ($q) => $q->where('examination_id', $examId))
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId));

        $reportCards = $query->orderByDesc('percentage')->paginate(20)->withQueryString();
        return view('modules.results.index', compact('examinations', 'classes', 'examId', 'classId', 'reportCards'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'examination_id' => ['required', 'exists:examinations,id'],
            'class_id' => ['required', 'exists:school_classes,id'],
        ]);

        $exam = Examination::findOrFail($data['examination_id']);
        $students = Student::where('current_class_id', $data['class_id'])->where('status', 'active')->get();

        DB::transaction(function () use ($exam, $students, $data) {
            $generated = [];
            foreach ($students as $student) {
                $marks = Mark::with('examSubject')
                    ->where('examination_id', $exam->id)
                    ->where('student_id', $student->id)
                    ->get();

                if ($marks->isEmpty()) continue;

                $maxTotal = $marks->sum(fn ($m) => $m->examSubject->max_marks ?? 100);
                $obtainedTotal = $marks->sum('total_marks');
                $pct = $maxTotal > 0 ? round(($obtainedTotal / $maxTotal) * 100, 2) : 0;
                $passedAll = $marks->every('is_passed');

                $attTotal = Attendance::where('student_id', $student->id)->count();
                $attPresent = Attendance::where('student_id', $student->id)->whereIn('status', ['present', 'late'])->count();
                $attPct = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100;

                $card = ReportCard::updateOrCreate(
                    ['examination_id' => $exam->id, 'student_id' => $student->id],
                    [
                        'academic_year_id' => $exam->academic_year_id,
                        'school_class_id' => $student->current_class_id,
                        'division_id' => $student->current_division_id,
                        'total_max_marks' => $maxTotal,
                        'total_obtained_marks' => $obtainedTotal,
                        'percentage' => $pct,
                        'grade' => GradingRule::gradeFor($pct),
                        'attendance_percentage' => $attPct,
                        'result_status' => $passedAll ? 'pass' : 'fail',
                        'teacher_remarks' => $pct >= 75 ? 'Excellent performance!' : ($passedAll ? 'Good effort, keep improving.' : 'Needs extra attention.'),
                        'generated_at' => now(),
                    ]
                );
                $generated[] = $card;
            }

            // Assign class-wise rank
            $ranked = ReportCard::where('examination_id', $exam->id)
                ->where('school_class_id', $data['class_id'])
                ->orderByDesc('percentage')
                ->get();
            foreach ($ranked as $idx => $rc) {
                $rc->update(['rank' => $idx + 1]);
            }
        });

        return back()->with('success', 'Report cards generated and class ranks updated.');
    }

    public function downloadPdf(ReportCard $reportCard)
    {
        $reportCard->load(['student', 'examination', 'schoolClass', 'division', 'academicYear']);
        $marks = Mark::with('examSubject.subject')
            ->where('examination_id', $reportCard->examination_id)
            ->where('student_id', $reportCard->student_id)
            ->get();

        $pdf = Pdf::loadView('pdf.report-card', compact('reportCard', 'marks'));
        return $pdf->download('Report-Card-' . $reportCard->student->student_uid . '.pdf');
    }
}
