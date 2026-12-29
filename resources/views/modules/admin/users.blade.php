@extends('layouts.app')
@section('title', 'Users & Roles')
@section('breadcrumb', 'Administration / Users & Staff Credentials')

@section('content')
<x-page-header title="Users &amp; Staff Account Management" subtitle="Create Accountant, Librarian (max 2), and Teacher accounts with auto-generated Login IDs and temporary passwords." />

@if(session('generated_credentials'))
    @php $cred = session('generated_credentials'); @endphp
    <div class="mb-6 p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border-2 border-amber-400 shadow-sm">
        <div class="inline-flex items-center gap-2 text-amber-800 dark:text-amber-300 font-bold text-sm mb-2">
            <i data-lucide="key-round" class="w-4 h-4"></i> {{ $cred['role'] }} Credentials Generated — Share with {{ $cred['name'] }}
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200">
                <div class="text-slate-400 uppercase font-bold text-[10px]">Login ID</div>
                <div class="font-mono font-bold text-sm text-[#0c2340] dark:text-white">{{ $cred['login_id'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200">
                <div class="text-slate-400 uppercase font-bold text-[10px]">Email</div>
                <div class="font-mono font-bold text-sm text-[#0c2340] dark:text-white">{{ $cred['email'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200">
                <div class="text-slate-400 uppercase font-bold text-[10px]">Temporary Password</div>
                <div class="font-mono font-bold text-sm text-rose-600 dark:text-amber-300">{{ $cred['password'] }}</div>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5 h-fit">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Create Staff / User Account</h2>
            <span class="text-[11px] font-semibold text-slate-500">Librarians: {{ $librarianCount }}/2</span>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Full Name *</label><input type="text" name="name" required class="sms-input"></div>
            <div><label class="sms-label">Email *</label><input type="email" name="email" required class="sms-input"></div>
            <div><label class="sms-label">Phone</label><input type="text" name="phone" class="sms-input"></div>
            <div>
                <label class="sms-label">Role *</label>
                <select name="role_id" required class="sms-input">
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Temporary Password (leave blank to auto-generate)</label>
                <input type="text" name="password" placeholder="Auto-generated if empty" class="sms-input">
            </div>
            <button type="submit" class="sms-btn-primary w-full">Create Account &amp; Generate Login</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <form method="GET" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, Login ID, or email..." class="sms-input max-w-xs">
            <select name="role" class="sms-input max-w-[180px]">
                <option value="">All Roles</option>
                @foreach($roles as $r)
                    <option value="{{ $r->slug }}" {{ request('role') === $r->slug ? 'selected' : '' }}>{{ $r->name }}</option>
                @endforeach
            </select>
            <button class="sms-btn-secondary">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="sms-table-th">Login ID</th>
                        <th class="sms-table-th">User</th>
                        <th class="sms-table-th">Role</th>
                        <th class="sms-table-th">Status</th>
                        <th class="sms-table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td class="sms-table-td font-mono text-xs font-bold">{{ $u->login_id ?? '-' }}</td>
                        <td class="sms-table-td">
                            <div class="font-medium">{{ $u->name }}</div>
                            <div class="text-xs text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="sms-table-td"><x-badge type="brand">{{ $u->primaryRoleName() }}</x-badge></td>
                        <td class="sms-table-td">
                            <x-badge :type="$u->is_active ? 'success' : 'danger'">{{ $u->is_active ? 'Active' : 'Inactive' }}</x-badge>
                            @if($u->must_change_password)
                                <x-badge type="warning">Temp PW</x-badge>
                            @endif
                        </td>
                        <td class="sms-table-td text-right space-x-1 whitespace-nowrap">
                            <form action="{{ route('admin.users.reset-password', $u) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-xs px-2 py-1 rounded bg-amber-50 text-amber-700 hover:bg-amber-100 font-semibold">Reset PW</button>
                            </form>
                            <form action="{{ route('admin.users.toggle', $u) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-xs px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 hover:bg-slate-200">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                            @if($u->id !== auth()->id())
                            <form id="del-user-{{ $u->id }}" action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del-user-{{ $u->id }}')" class="text-xs px-2 py-1 rounded text-rose-600 hover:bg-rose-50">Delete</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
