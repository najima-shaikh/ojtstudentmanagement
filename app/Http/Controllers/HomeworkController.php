<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $homeworks = Homework::with(['schoolClass', 'division', 'subject', 'teacher'])
            ->withCount('submissions')
            ->when($request->filled('class_id'), fn ($q) => $q->where('school_class_id', $request->class_id))
            ->latest('id')
            ->paginate(12);

        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();

        return view('modules.homework.index', compact('homeworks', 'classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date'],
            'max_marks' => ['required', 'integer', 'min:1', 'max:100'],
            'attachment' => ['nullable', 'file', 'max:5120'],
        ]);

        $year = AcademicYear::current();
        $teacherId = $data['teacher_id'] ?? auth()->user()->teacher?->id ?? Teacher::first()?->id;
        $path = $request->hasFile('attachment') ? $request->file('attachment')->store('homework', 'public') : null;

        Homework::create([
            'academic_year_id' => $year->id,
            'school_class_id' => $data['school_class_id'],
            'division_id' => $data['division_id'] ?? null,
            'subject_id' => $data['subject_id'],
            'teacher_id' => $teacherId,
            'title' => $data['title'],
            'description' => $data['description'],
            'due_date' => $data['due_date'],
            'max_marks' => $data['max_marks'],
            'attachment_path' => $path,
        ]);

        return back()->with('success', 'Homework assigned successfully.');
    }

    public function show(Homework $homework)
    {
        $homework->load(['schoolClass', 'division', 'subject', 'teacher', 'submissions.student']);
        return view('modules.homework.show', compact('homework'));
    }

    public function gradeSubmission(Request $request, HomeworkSubmission $submission)
    {
        $data = $request->validate([
            'marks_obtained' => ['required', 'numeric', 'min:0'],
            'teacher_feedback' => ['nullable', 'string'],
        ]);
        $submission->update([
            'marks_obtained' => $data['marks_obtained'],
            'teacher_feedback' => $data['teacher_feedback'] ?? null,
            'status' => 'graded',
            'graded_by' => auth()->id(),
        ]);
        return back()->with('success', 'Submission graded.');
    }

    public function destroy(Homework $homework)
    {
        $homework->delete();
        return back()->with('success', 'Homework deleted.');
    }
}
