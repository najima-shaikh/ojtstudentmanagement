<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with(['schoolClass', 'creator'])->latest('id')->paginate(12);
        $classes = SchoolClass::orderBy('numeric_level')->get();
        return view('modules.announcements.index', compact('announcements', 'classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'target_role' => ['required', 'string', 'max:40'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
        ]);
        $data['published_at'] = now();
        $data['created_by'] = auth()->id();
        Announcement::create($data);
        return back()->with('success', 'Announcement published.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }
}
