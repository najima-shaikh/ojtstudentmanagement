<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\SportsEvent;
use App\Models\SportsParticipant;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SportController extends Controller
{
    public function index()
    {
        $events = SportsEvent::with(['coach', 'participants.student', 'participants.house'])
            ->latest('event_date')->paginate(10);
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $houses = House::all();
        return view('modules.sports.index', compact('events', 'teachers', 'students', 'houses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sport_category' => ['required', 'string', 'max:60'],
            'event_date' => ['required', 'date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'coach_teacher_id' => ['nullable', 'exists:teachers,id'],
            'house_based' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);
        $data['house_based'] = $request->boolean('house_based');
        SportsEvent::create($data);
        return back()->with('success', 'Sports event created.');
    }

    public function addParticipant(Request $request, SportsEvent $sportsEvent)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'house_id' => ['nullable', 'exists:houses,id'],
            'position' => ['nullable', 'string', 'max:40'],
            'score' => ['nullable', 'string', 'max:40'],
        ]);
        SportsParticipant::updateOrCreate(
            ['sports_event_id' => $sportsEvent->id, 'student_id' => $data['student_id']],
            ['house_id' => $data['house_id'] ?? null, 'position' => $data['position'] ?? null, 'score' => $data['score'] ?? null, 'attendance_status' => 'present']
        );
        return back()->with('success', 'Sports participant updated.');
    }

    public function destroy(SportsEvent $sportsEvent)
    {
        $sportsEvent->delete();
        return back()->with('success', 'Sports event deleted.');
    }
}
