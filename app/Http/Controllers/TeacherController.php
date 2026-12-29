<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\TeacherAttendance;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with(['user', 'assignments.schoolClass', 'assignments.division', 'assignments.subject']);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('full_name', 'like', "%$s%")
                ->orWhere('teacher_code', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%"));
        }
        $teachers = $query->orderBy('teacher_code')->paginate(15)->withQueryString();
        $totalTeachers = Teacher::count();
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        return view('modules.teachers.index', compact('teachers', 'totalTeachers', 'classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female,other'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:teachers,email', 'unique:users,email'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'address' => ['nullable', 'string'],
        ]);

        if (Teacher::count() >= 30) {
            return back()->with('error', 'Maximum limit of 30 teachers reached for this school. Archive/remove an inactive teacher first.');
        }

        $tempPassword = 'Sch@' . Str::upper(Str::random(3)) . rand(100, 999);
        $teacherCode = '';

        DB::transaction(function () use ($data, $tempPassword, &$teacherCode) {
            $seq = (Teacher::withTrashed()->max('id') ?? 0) + 1;
            $teacherCode = 'TCH' . str_pad($seq, 4, '0', STR_PAD_LEFT);
            while (User::withTrashed()->where('login_id', $teacherCode)->exists()) {
                $seq++;
                $teacherCode = 'TCH' . str_pad($seq, 4, '0', STR_PAD_LEFT);
            }

            $role = Role::where('slug', 'teacher')->first();
            $user = User::create([
                'name' => $data['full_name'],
                'email' => $data['email'],
                'login_id' => $teacherCode,
                'phone' => $data['phone'],
                'password' => Hash::make($tempPassword),
                'must_change_password' => true,
                'is_active' => true,
            ]);
            if ($role) {
                $user->roles()->attach($role->id);
            }

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'teacher_code' => $teacherCode,
                'full_name' => $data['full_name'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'qualification' => $data['qualification'] ?? null,
                'experience_years' => $data['experience_years'] ?? 0,
                'joining_date' => $data['joining_date'] ?? now()->toDateString(),
                'salary' => $data['salary'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            AuditService::log('teacher_created', Teacher::class, $teacher->id, null, ['login_id' => $teacherCode]);
        });

        return back()
            ->with('success', "Teacher added! Login credentials generated for {$data['full_name']}.")
            ->with('generated_credentials', [
                'role' => 'Teacher',
                'name' => $data['full_name'],
                'login_id' => $teacherCode,
                'email' => $data['email'],
                'password' => $tempPassword,
                'login_url' => route('login.staff'),
            ]);
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'assignments.schoolClass', 'assignments.division', 'assignments.subject', 'attendances', 'leaves']);
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();
        return view('modules.teachers.show', compact('teacher', 'classes', 'subjects'));
    }

    public function assign(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'is_class_teacher' => ['nullable', 'boolean'],
        ]);

        $year = AcademicYear::current();
        TeacherAssignment::create([
            'teacher_id' => $teacher->id,
            'academic_year_id' => $year->id,
            'school_class_id' => $data['school_class_id'],
            'division_id' => $data['division_id'],
            'subject_id' => $data['subject_id'] ?? null,
            'is_class_teacher' => $request->boolean('is_class_teacher'),
        ]);

        return back()->with('success', 'Assignment added to teacher.');
    }

    public function markAttendance(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,late,half_day,on_leave'],
        ]);
        TeacherAttendance::updateOrCreate(
            ['teacher_id' => $data['teacher_id'], 'date' => $data['date']],
            ['status' => $data['status']]
        );
        return back()->with('success', 'Teacher attendance recorded.');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->user) {
            $teacher->user->update(['is_active' => false]);
        }
        $teacher->delete();
        return back()->with('success', 'Teacher removed and login deactivated.');
    }
}
