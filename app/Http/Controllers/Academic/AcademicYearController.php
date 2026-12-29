<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        return view('modules.academics.years', compact('years'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:academic_years,name'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_current' => ['nullable', 'boolean'],
        ]);
        if ($request->boolean('is_current')) {
            AcademicYear::query()->update(['is_current' => false]);
        }
        AcademicYear::create([
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'is_current' => $request->boolean('is_current'),
        ]);
        return back()->with('success', 'Academic year created.');
    }

    public function setCurrent(AcademicYear $academicYear)
    {
        AcademicYear::query()->update(['is_current' => false]);
        $academicYear->update(['is_current' => true]);
        return back()->with('success', $academicYear->name . ' set as current academic year.');
    }
}
