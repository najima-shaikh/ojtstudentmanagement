<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Homework;
use App\Models\SchoolEvent;
use App\Models\Student;

class ParentPortalController extends Controller
{
    public function dashboard()
    {
        $parent = auth()->user()->parentProfile()->with(['students.currentClass', 'students.currentDivision', 'students.reportCards.examination', 'students.fees'])->firstOrFail();
        $children = $parent->students;
        $notices = Announcement::whereIn('target_role', ['all', 'parent'])->latest('id')->take(5)->get();
        $events = SchoolEvent::whereDate('start_date', '>=', now()->toDateString())->orderBy('start_date')->take(4)->get();

        return view('portals.parent.dashboard', compact('parent', 'children', 'notices', 'events'));
    }

    public function children()
    {
        $parent = auth()->user()->parentProfile()->with(['students.currentClass', 'students.currentDivision'])->firstOrFail();
        return view('portals.parent.children', ['parent' => $parent, 'children' => $parent->students]);
    }

    public function showChild(Student $student)
    {
        $parent = auth()->user()->parentProfile;
        if (!$parent || !$parent->students->contains('id', $student->id)) {
            abort(403, 'You can only view records of your linked child.');
        }

        $student->load([
            'currentClass', 'currentDivision', 'attendances', 'reportCards.examination',
            'fees.feeStructure', 'fees.payments', 'behaviourRecords', 'achievements',
            'activityParticipations.activity', 'sportsParticipations.sportsEvent',
        ]);

        $homeworks = Homework::with('subject')->where('school_class_id', $student->current_class_id)->latest('id')->take(8)->get();

        return view('portals.parent.child-detail', compact('student', 'homeworks'));
    }
}
