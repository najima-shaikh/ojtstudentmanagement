<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::withCount('classes');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%"));
        }
        $subjects = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('modules.academics.subjects', compact('subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:25', 'unique:subjects,code'],
            'category' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
        ]);
        Subject::create($data);
        return back()->with('success', 'Subject created.');
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:25', 'unique:subjects,code,' . $subject->id],
            'category' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
        ]);
        $subject->update($data);
        return back()->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', 'Subject deleted.');
    }
}
