<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\House;
use App\Models\HouseMember;
use App\Models\HousePoint;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    public function index()
    {
        $houses = House::with(['houseTeacher', 'captain'])->withCount('members')->orderByDesc('points')->get();
        $pointLogs = HousePoint::with('house')->latest('id')->take(15)->get();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('full_name')->get();

        return view('modules.houses.index', compact('houses', 'pointLogs', 'students', 'teachers'));
    }

    public function assignMember(Request $request)
    {
        $data = $request->validate([
            'house_id' => ['required', 'exists:houses,id'],
            'student_id' => ['required', 'exists:students,id'],
        ]);
        $year = AcademicYear::current();
        HouseMember::updateOrCreate(
            ['student_id' => $data['student_id'], 'academic_year_id' => $year->id],
            ['house_id' => $data['house_id']]
        );
        return back()->with('success', 'Student assigned to house.');
    }

    public function awardPoints(Request $request, House $house)
    {
        $data = $request->validate([
            'points' => ['required', 'integer', 'min:-500', 'max:500'],
            'reason' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
        ]);
        HousePoint::create([
            'house_id' => $house->id,
            'points' => $data['points'],
            'reason' => $data['reason'],
            'category' => $data['category'],
            'awarded_by' => auth()->id(),
            'awarded_date' => now()->toDateString(),
        ]);
        $house->increment('points', $data['points']);
        return back()->with('success', 'House points updated.');
    }
}
