<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\CurriculumChapter;
use App\Models\SchoolClass;
use App\Models\StudyMaterial;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        $classId = $request->input('class_id');
        $subjectId = $request->input('subject_id');

        $chapters = CurriculumChapter::with(['schoolClass', 'subject', 'teacher'])
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
            ->orderBy('school_class_id')->orderBy('chapter_number')
            ->paginate(15)->withQueryString();

        $materials = StudyMaterial::with(['schoolClass', 'subject'])
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->latest('id')->take(12)->get();

        return view('modules.curriculum.index', compact('classes', 'subjects', 'chapters', 'materials', 'classId', 'subjectId'));
    }

    public function storeChapter(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'chapter_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'learning_objectives' => ['nullable', 'string'],
            'topics' => ['nullable', 'string'],
        ]);

        $year = AcademicYear::current();
        CurriculumChapter::create([
            'academic_year_id' => $year->id,
            'school_class_id' => $data['school_class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => auth()->user()->teacher?->id ?? Teacher::first()?->id,
            'chapter_number' => $data['chapter_number'],
            'title' => $data['title'],
            'learning_objectives' => $data['learning_objectives'] ?? null,
            'topics' => $data['topics'] ?? null,
        ]);

        return back()->with('success', 'Syllabus chapter added.');
    }

    public function updateProgress(Request $request, CurriculumChapter $chapter)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
            'completion_percentage' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
        $chapter->update([
            'status' => $data['status'],
            'completion_percentage' => $data['status'] === 'completed' ? 100 : $data['completion_percentage'],
            'completed_at' => $data['status'] === 'completed' ? now()->toDateString() : null,
        ]);
        return back()->with('success', 'Syllabus progress updated.');
    }

    public function storeMaterial(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'material_type' => ['required', 'in:notes,pdf,worksheet,presentation'],
            'file' => ['required', 'file', 'max:10240'],
            'description' => ['nullable', 'string'],
        ]);

        $path = $request->file('file')->store('study_materials', 'public');
        StudyMaterial::create([
            'school_class_id' => $data['school_class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => auth()->user()->teacher?->id ?? Teacher::first()?->id,
            'title' => $data['title'],
            'material_type' => $data['material_type'],
            'file_path' => $path,
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('success', 'Study material uploaded.');
    }
}
