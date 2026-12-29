<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")
                ->orWhere('login_id', 'like', "%$s%"));
        }
        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('slug', $request->role));
        }
        $users = $query->latest('id')->paginate(15)->withQueryString();
        // Exclude removed roles (principal, parent) from Admin UI
        $roles = Role::whereNotIn('slug', ['principal', 'parent'])->get();
        $librarianCount = User::whereHas('roles', fn ($q) => $q->where('slug', 'librarian'))->count();
        return view('modules.admin.users', compact('users', 'roles', 'librarianCount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $role = Role::findOrFail($data['role_id']);

        if ($role->slug === 'librarian') {
            $libCount = User::whereHas('roles', fn ($q) => $q->where('slug', 'librarian'))->count();
            if ($libCount >= 2) {
                return back()->with('error', 'Maximum limit of 2 Librarians reached.');
            }
        }

        $prefix = match ($role->slug) {
            'super_admin', 'school_admin' => 'ADMIN',
            'teacher' => 'TCH',
            'accountant' => 'ACC',
            'librarian' => 'LIB',
            'transport_manager' => 'TRN',
            default => 'STU',
        };
        $seq = (User::withTrashed()->max('id') ?? 0) + 1;
        $loginId = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
        while (User::withTrashed()->where('login_id', $loginId)->exists()) {
            $seq++;
            $loginId = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
        }

        $isStaff = in_array($role->slug, ['teacher', 'accountant', 'librarian', 'transport_manager']);
        $plainPassword = !empty($data['password']) ? $data['password'] : ('Sch@' . Str::upper(Str::random(3)) . rand(100, 999));

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'login_id' => $loginId,
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($plainPassword),
            'must_change_password' => $isStaff,
            'is_active' => true,
        ]);
        $user->roles()->sync([$role->id]);
        AuditService::log('user_created', User::class, $user->id, null, ['email' => $user->email, 'login_id' => $loginId, 'role' => $role->slug]);

        return back()
            ->with('success', "{$role->name} account created!")
            ->with('generated_credentials', [
                'role' => $role->name,
                'name' => $user->name,
                'login_id' => $loginId,
                'email' => $user->email,
                'password' => $plainPassword,
                'login_url' => $isStaff ? route('login.staff') : ($role->slug === 'student' ? route('login.student') : route('login.admin')),
            ]);
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        AuditService::log('user_status_toggled', User::class, $user->id, null, ['is_active' => $user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $tempPassword = $request->input('password') ?: ('Sch@' . Str::upper(Str::random(3)) . rand(100, 999));
        $user->update([
            'password' => Hash::make($tempPassword),
            'must_change_password' => true,
            'login_attempts' => 0,
            'locked_until' => null,
        ]);
        AuditService::log('admin_password_reset', User::class, $user->id);
        return back()
            ->with('success', 'Temporary password reset for ' . $user->name)
            ->with('generated_credentials', [
                'role' => $user->primaryRoleName(),
                'name' => $user->name,
                'login_id' => $user->login_id ?? '-',
                'email' => $user->email,
                'password' => $tempPassword,
                'login_url' => route('login.staff'),
            ]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }
        $user->delete();
        AuditService::log('user_deleted', User::class, $user->id);
        return back()->with('success', 'User deleted.');
    }

    public function auditLogs(Request $request)
    {
        $logs = AuditLog::with('user')->latest('id')->paginate(25);
        return view('modules.admin.audit-logs', compact('logs'));
    }
}
