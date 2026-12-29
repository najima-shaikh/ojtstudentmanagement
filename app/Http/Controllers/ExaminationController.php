<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Examination;
use App\Models\ExamSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ExaminationController extends Controller
{
    public function index()
    {
        $examinations = Examination::with(['academicYear', 'examSubjects.schoolClass', 'examSubjects.subject', 'examSubjects.invigilator'])
            ->latest('start_date')->paginate(10);
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('modules.examinations.index', compact('examinations', 'classes', 'subjects', 'teachers', 'academicYears'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:255'],
            'exam_type' => ['required', 'in:unit_test,weekly_test,monthly_test,terminal,half_yearly,annual,practical,oral'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'instructions' => ['nullable', 'string'],
        ]);
        Examination::create($data);
        return back()->with('success', 'Examination created. Now schedule subject papers below.');
    }

    public function addSubject(Request $request, Examination $examination)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'exam_date' => ['required', 'date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'room_number' => ['nullable', 'string', 'max:30'],
            'invigilator_id' => ['nullable', 'exists:teachers,id'],
            'max_marks' => ['required', 'integer', 'min:1', 'max:500'],
            'passing_marks' => ['required', 'integer', 'min:1'],
        ]);

        ExamSubject::updateOrCreate(
            ['examination_id' => $examination->id, 'school_class_id' => $data['school_class_id'], 'subject_id' => $data['subject_id']],
            $data
        );
        return back()->with('success', 'Subject paper scheduled in examination timetable.');
    }

    public function destroySubject(ExamSubject $examSubject)
    {
        $examSubject->delete();
        return back()->with('success', 'Scheduled paper removed.');
    }

    public function togglePublish(Examination $examination)
    {
        $examination->update(['is_published' => !$examination->is_published]);
        return back()->with('success', 'Examination publish status updated.');
    }

    public function destroy(Examination $examination)
    {
        $examination->delete();
        return back()->with('success', 'Examination deleted.');
    }
}
