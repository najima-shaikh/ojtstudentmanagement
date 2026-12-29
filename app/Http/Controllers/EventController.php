<?php

namespace App\Http\Controllers;

use App\Models\SchoolEvent;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = SchoolEvent::orderBy('start_date')->paginate(15);
        return view('modules.events.index', compact('events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_holiday' => ['nullable', 'boolean'],
        ]);
        $data['is_holiday'] = $request->boolean('is_holiday');
        $data['created_by'] = auth()->id();
        SchoolEvent::create($data);
        return back()->with('success', 'Event added to school calendar.');
    }

    public function destroy(SchoolEvent $event)
    {
        $event->delete();
        return back()->with('success', 'Event removed.');
    }
}
