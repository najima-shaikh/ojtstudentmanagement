<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Student;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::with('student.currentClass')->latest('award_date')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.achievements.index', compact('achievements', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:academic,sports,cultural,attendance,other'],
            'award_level' => ['required', 'string', 'max:60'],
            'award_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);
        Achievement::create($data);
        return back()->with('success', 'Award / Achievement recorded.');
    }
}
