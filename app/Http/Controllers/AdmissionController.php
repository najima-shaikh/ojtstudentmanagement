<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Admission;
use App\Models\Division;
use App\Models\ParentProfile;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdmissionController extends Controller
{
    public function publicForm()
    {
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('modules.admissions.public-form', compact('classes', 'academicYears'));
    }

    public function index(Request $request)
    {
        $admissions = Admission::with(['applyingClass', 'academicYear'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('id')->paginate(15)->withQueryString();
        return view('modules.admissions.index', compact('admissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'applying_class_id' => ['required', 'exists:school_classes,id'],
            'student_name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_phone' => ['required', 'string', 'max:20'],
            'parent_email' => ['nullable', 'email'],
            'address' => ['nullable', 'string'],
        ]);

        $seq = (Admission::max('id') ?? 0) + 1;
        $data['application_number'] = 'APP-' . date('Y') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
        $admission = Admission::create($data);

        if (auth()->check()) {
            return redirect()->route('admissions.index')->with('success', 'Application submitted: ' . $admission->application_number);
        }
        return back()->with('success', 'Application submitted! Your Application Number is ' . $admission->application_number);
    }

    public function review(Request $request, Admission $admission)
    {
        $request->validate(['status' => ['required', 'in:approved,rejected']]);

        if ($request->status === 'rejected') {
            $admission->update(['status' => 'rejected', 'reviewed_by' => auth()->id(), 'remarks' => $request->remarks]);
            return back()->with('success', 'Application rejected.');
        }

        DB::transaction(function () use ($admission) {
            $div = Division::where('school_class_id', $admission->applying_class_id)->first();
            $nextSeq = (Student::max('id') ?? 0) + 1;
            $uid = 'STU' . date('Y') . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
            $admNo = 'ADM-' . date('Y') . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

            $role = Role::where('slug', 'student')->first();
            $email = strtolower($uid) . '@student.school.edu';
            $user = User::create([
                'name' => $admission->student_name,
                'email' => $email,
                'phone' => $admission->parent_phone,
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]);
            if ($role) $user->roles()->attach($role->id);

            $student = Student::create([
                'user_id' => $user->id,
                'student_uid' => $uid,
                'admission_number' => $admNo,
                'full_name' => $admission->student_name,
                'dob' => $admission->dob,
                'gender' => $admission->gender,
                'blood_group' => $admission->blood_group,
                'email' => $email,
                'address' => $admission->address,
                'admission_date' => now()->toDateString(),
                'previous_school' => $admission->previous_school,
                'status' => 'active',
                'current_class_id' => $admission->applying_class_id,
                'current_division_id' => $div?->id,
                'current_academic_year_id' => $admission->academic_year_id,
                'roll_number' => str_pad($nextSeq, 2, '0', STR_PAD_LEFT),
            ]);

            if ($div) {
                StudentEnrollment::create([
                    'student_id' => $student->id,
                    'academic_year_id' => $admission->academic_year_id,
                    'school_class_id' => $admission->applying_class_id,
                    'division_id' => $div->id,
                    'roll_number' => $student->roll_number,
                    'status' => 'enrolled',
                ]);
            }

            $parent = ParentProfile::firstOrCreate(
                ['phone' => $admission->parent_phone],
                ['full_name' => $admission->parent_name, 'email' => $admission->parent_email, 'address' => $admission->address]
            );
            $student->parents()->syncWithoutDetaching([$parent->id => ['is_primary' => true]]);

            $admission->update(['status' => 'enrolled', 'reviewed_by' => auth()->id()]);
        });

        return back()->with('success', 'Admission approved and student enrolled.');
    }
}
