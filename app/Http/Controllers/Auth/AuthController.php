<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Division;
use App\Models\LoginHistory;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function showStudentLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.student-login');
    }

    public function showStaffLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.staff-login');
    }

    public function showAdminLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.admin-login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $classes = \Illuminate\Support\Facades\Cache::remember('all_classes_list', 600, fn () => SchoolClass::orderBy('numeric_level')->get());
        return view('auth.register', compact('classes'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $seq = (Student::max('id') ?? 0) + 1;
            $studentUid = 'STU' . date('Y') . str_pad($seq, 4, '0', STR_PAD_LEFT);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'login_id' => $studentUid,
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'must_change_password' => false,
                'is_active' => true,
            ]);

            $role = Role::where('slug', 'student')->first();
            if ($role) {
                $user->roles()->attach($role->id);
            }

            $year = AcademicYear::current();
            $cls = SchoolClass::find($data['school_class_id']);
            $div = $cls ? Division::where('school_class_id', $cls->id)->first() : null;

            $student = Student::create([
                'user_id' => $user->id,
                'student_uid' => $studentUid,
                'admission_number' => 'ADM-' . date('Y') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                'full_name' => $data['name'],
                'dob' => '2012-01-01',
                'gender' => 'other',
                'phone' => $data['phone'],
                'email' => $data['email'],
                'admission_date' => now()->toDateString(),
                'status' => 'active',
                'current_class_id' => $cls?->id,
                'current_division_id' => $div?->id,
                'current_academic_year_id' => $year?->id,
                'roll_number' => str_pad($seq, 2, '0', STR_PAD_LEFT),
            ]);

            if ($year && $cls && $div) {
                StudentEnrollment::create([
                    'student_id' => $student->id,
                    'academic_year_id' => $year->id,
                    'school_class_id' => $cls->id,
                    'division_id' => $div->id,
                    'roll_number' => $student->roll_number,
                    'status' => 'enrolled',
                ]);
            }

            AuditService::log('student_registered', User::class, $user->id, null, ['student_uid' => $studentUid]);
            return $user;
        });

        return redirect()
            ->route('login.student')
            ->with('success', "Student account created! Your Student ID is {$user->login_id}. Please sign in below.")
            ->with('registered_email', $user->email);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'], // Accepts Email OR Login ID
            'password' => ['required', 'string'],
            'portal' => ['nullable', 'in:student,staff,admin'],
        ]);

        $identifier = trim($request->input('email'));
        $portal = $request->input('portal');

        // Look up by Email OR Login ID (e.g. TCH0001, LIB0001, ACC0001, STU20260001, ADMIN001)
        $user = User::with('roles')
            ->where('email', $identifier)
            ->orWhere('login_id', strtoupper($identifier))
            ->orWhere('login_id', $identifier)
            ->first();

        if ($user && $user->locked_until && $user->locked_until->isFuture()) {
            return back()->withErrors([
                'email' => 'Account temporarily locked due to multiple failed attempts. Try again ' . $user->locked_until->diffForHumans() . '.',
            ])->onlyInput('email');
        }

        if ($user && !$user->is_active) {
            return back()->withErrors(['email' => 'Your account is deactivated. Please contact the School Admin.'])->onlyInput('email');
        }

        // Enforce proper portal separation
        if ($user && $portal) {
            $role = $user->primaryRoleSlug();
            if ($portal === 'admin' && !in_array($role, ['super_admin', 'school_admin'])) {
                return back()->withErrors(['email' => 'This login page is strictly for the School Admin. Please use the Student or Staff Login portal.'])->onlyInput('email');
            }
            if ($portal === 'student' && $role !== 'student') {
                return back()->withErrors(['email' => 'This login page is for Students only. Staff and Admin must use their dedicated login portal.'])->onlyInput('email');
            }
            if ($portal === 'staff' && !in_array($role, ['teacher', 'accountant', 'librarian', 'transport_manager'])) {
                return back()->withErrors(['email' => 'This login page is for Staff (Teachers, Accountant, Librarians) only.'])->onlyInput('email');
            }
        }

        // Verify password against already-fetched user (avoids duplicate remote SELECT from Auth::attempt)
        if ($user && Hash::check($request->input('password'), $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
                'login_attempts' => 0,
                'locked_until' => null,
            ]);

            LoginHistory::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            AuditService::log('login', User::class, $user->id, null, ['portal' => $portal ?? 'direct']);

            if ($user->must_change_password) {
                return redirect()->route('first-login.password')
                    ->with('info', 'For security, please change your temporary password before continuing.');
            }

            return redirect()->intended(route('dashboard'));
        }

        if ($user) {
            $attempts = $user->login_attempts + 1;
            $user->update([
                'login_attempts' => $attempts,
                'locked_until' => $attempts >= 5 ? now()->addMinutes(15) : null,
            ]);
            LoginHistory::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
            ]);
        }

        return back()->withErrors([
            'email' => 'Invalid Email / Login ID or Password. Please try again.',
        ])->onlyInput('email');
    }

    public function showFirstLoginPassword()
    {
        $user = Auth::user();
        if (!$user->must_change_password) {
            return redirect()->route('dashboard');
        }
        return view('auth.first-login-password', compact('user'));
    }

    public function updateFirstLoginPassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'password.different' => 'Your new password must be different from the temporary password.',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The temporary password you entered is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);

        AuditService::log('first_login_password_changed', User::class, $user->id);

        return redirect()->route('dashboard')->with('success', 'Password updated successfully! Welcome to your dashboard.');
    }

    public function logout(Request $request)
    {
        AuditService::log('logout', User::class, Auth::id());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('status', 'If an account exists with this email, a password reset link has been generated.');
        }

        $plainToken = Str::random(48);
        DB::table('password_resets')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($plainToken), 'created_at' => now()]
        );

        $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);
        AuditService::log('password_reset_requested', User::class, $user->id);

        $response = back()->with('status', 'Password reset link generated! Use the button below to set your new password.');
        if (app()->isLocal()) {
            $response->with('reset_url', $resetUrl);
        }
        return $response;
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_resets')->where('email', $data['email'])->first();
        if (!$record || !Hash::check($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired password reset link.'])->withInput();
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_resets')->where('email', $data['email'])->delete();
            return back()->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email address.']);
        }

        $user->update([
            'password' => Hash::make($data['password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
            'login_attempts' => 0,
            'locked_until' => null,
        ]);
        DB::table('password_resets')->where('email', $data['email'])->delete();
        AuditService::log('password_reset_completed', User::class, $user->id);

        return redirect()
            ->route('login')
            ->with('success', 'Password reset successfully! Please sign in using your portal.');
    }

    public function profile()
    {
        $user = Auth::user()->load('roles');
        $loginHistories = $user->loginHistories()->latest('logged_in_at')->take(10)->get();
        return view('auth.profile', compact('user', 'loginHistories'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'locale' => ['required', 'in:en,hi,mr'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        session(['locale' => $user->locale]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);
        AuditService::log('password_changed', User::class, $user->id);

        return back()->with('success', 'Password changed successfully.');
    }
}
