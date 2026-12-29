<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentProfile::with('students.currentClass');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('full_name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        $parents = $query->latest('id')->paginate(15)->withQueryString();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.parents.index', compact('parents', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'relation' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'student_ids' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($data) {
            $userId = null;
            if (!empty($data['email'])) {
                $role = Role::where('slug', 'parent')->first();
                $user = User::create([
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('password123'),
                    'is_active' => true,
                ]);
                if ($role) {
                    $user->roles()->attach($role->id);
                }
                $userId = $user->id;
            }

            $parent = ParentProfile::create([
                'user_id' => $userId,
                'full_name' => $data['full_name'],
                'relation' => $data['relation'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'occupation' => $data['occupation'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            if (!empty($data['student_ids'])) {
                $parent->students()->sync($data['student_ids']);
            }
        });

        return back()->with('success', 'Parent profile created and linked.');
    }

    public function linkStudent(Request $request, ParentProfile $parent)
    {
        $request->validate(['student_id' => ['required', 'exists:students,id']]);
        $parent->students()->syncWithoutDetaching([$request->student_id => ['is_primary' => true]]);
        return back()->with('success', 'Student linked to parent.');
    }
}
