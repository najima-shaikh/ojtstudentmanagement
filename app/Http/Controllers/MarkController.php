<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\ExamSubject;
use App\Models\GradingRule;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarkController extends Controller
{
    public function index(Request $request)
    {
        $examinations = Examination::latest('start_date')->get();
        $examId = $request->input('examination_id', $examinations->first()?->id);
        $examSubjects = $examId
            ? ExamSubject::with(['schoolClass', 'subject'])->where('examination_id', $examId)->get()
            : collect();

        $examSubjectId = $request->input('exam_subject_id', $examSubjects->first()?->id);
        $selectedExamSubject = $examSubjectId ? ExamSubject::with(['schoolClass', 'subject', 'examination'])->find($examSubjectId) : null;

        $students = collect();
        $existingMarks = collect();
        if ($selectedExamSubject) {
            $students = Student::where('current_class_id', $selectedExamSubject->school_class_id)
                ->where('status', 'active')
                ->orderBy('roll_number')
                ->get();
            $existingMarks = Mark::where('exam_subject_id', $selectedExamSubject->id)->get()->keyBy('student_id');
        }

        return view('modules.marks.index', compact('examinations', 'examId', 'examSubjects', 'examSubjectId', 'selectedExamSubject', 'students', 'existingMarks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'exam_subject_id' => ['required', 'exists:exam_subjects,id'],
            'marks' => ['required', 'array'],
        ]);

        $examSubject = ExamSubject::findOrFail($data['exam_subject_id']);

        DB::transaction(function () use ($data, $examSubject) {
            foreach ($data['marks'] as $studentId => $row) {
                $written = (float) ($row['written'] ?? 0);
                $practical = (float) ($row['practical'] ?? 0);
                $oral = (float) ($row['oral'] ?? 0);
                $internal = (float) ($row['internal'] ?? 0);
                $total = $written + $practical + $oral + $internal;
                $pct = $examSubject->max_marks > 0 ? round(($total / $examSubject->max_marks) * 100, 2) : 0;

                Mark::updateOrCreate(
                    ['exam_subject_id' => $examSubject->id, 'student_id' => $studentId],
                    [
                        'examination_id' => $examSubject->examination_id,
                        'written_marks' => $written,
                        'practical_marks' => $practical,
                        'oral_marks' => $oral,
                        'internal_marks' => $internal,
                        'total_marks' => $total,
                        'percentage' => $pct,
                        'grade' => GradingRule::gradeFor($pct),
                        'is_passed' => $total >= $examSubject->passing_marks,
                        'remarks' => $row['remarks'] ?? null,
                        'entered_by' => auth()->id(),
                    ]
                );
            }
        });

        return back()->with('success', 'Marks saved and grades calculated automatically.');
    }
}
