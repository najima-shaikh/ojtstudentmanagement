@extends('layouts.app')
@section('title', 'Teachers')
@section('breadcrumb', 'People / Teacher Management')

@section('content')
<x-page-header title="Teacher Management ({{ $totalTeachers }} / 30)" subtitle="Admin creates teacher accounts with auto-generated Login ID and temporary password (must be changed on first login)." />

@if(session('generated_credentials'))
    @php $cred = session('generated_credentials'); @endphp
    <div class="mb-6 p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border-2 border-amber-400 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 text-amber-800 dark:text-amber-300 font-bold text-sm">
                    <i data-lucide="key-round" class="w-4 h-4"></i> New {{ $cred['role'] }} Credentials Generated — Share with {{ $cred['name'] }}
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 text-xs">
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800">
                        <div class="text-slate-400 uppercase font-bold text-[10px]">Login ID</div>
                        <div class="font-mono font-bold text-sm text-[#0c2340] dark:text-white mt-0.5">{{ $cred['login_id'] }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800">
                        <div class="text-slate-400 uppercase font-bold text-[10px]">Email</div>
                        <div class="font-mono font-bold text-sm text-[#0c2340] dark:text-white mt-0.5">{{ $cred['email'] }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-800">
                        <div class="text-slate-400 uppercase font-bold text-[10px]">Temporary Password</div>
                        <div class="font-mono font-bold text-sm text-rose-600 dark:text-amber-300 mt-0.5">{{ $cred['password'] }}</div>
                    </div>
                </div>
                <p class="text-[11px] text-amber-800/80 dark:text-amber-300/80">
                    Login URL: <a href="{{ $cred['login_url'] }}" class="underline font-bold">{{ $cred['login_url'] }}</a> — Teacher will be prompted to set a new password on first login.
                </p>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5 h-fit">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Add New Teacher</h2>
            <x-badge :type="$totalTeachers >= 30 ? 'danger' : 'brand'">{{ $totalTeachers }} / 30</x-badge>
        </div>
        <form action="{{ route('teachers.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Full Name *</label><input type="text" name="full_name" required class="sms-input" placeholder="e.g. Mrs. Kavita Joshi"></div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="sms-label">Gender *</label>
                    <select name="gender" class="sms-input"><option value="female">Female</option><option value="male">Male</option><option value="other">Other</option></select>
                </div>
                <div><label class="sms-label">Phone *</label><input type="text" name="phone" required class="sms-input" placeholder="9876543210"></div>
            </div>
            <div><label class="sms-label">Email *</label><input type="email" name="email" required class="sms-input" placeholder="name@school.edu"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Qualification</label><input type="text" name="qualification" placeholder="M.Sc, B.Ed" class="sms-input"></div>
                <div><label class="sms-label">Experience (Yrs)</label><input type="number" name="experience_years" value="2" class="sms-input"></div>
            </div>
            <div><label class="sms-label">Salary (₹)</label><input type="number" name="salary" placeholder="35000" class="sms-input"></div>
            <button class="sms-btn-primary w-full" {{ $totalTeachers >= 30 ? 'disabled' : '' }}>
                <i data-lucide="user-plus" class="w-4 h-4"></i> Add Teacher &amp; Generate Login
            </button>
            <p class="text-[11px] text-slate-400 text-center">Login ID &amp; Temporary Password will be auto-generated.</p>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search teacher name, ID, or email..." class="sms-input max-w-xs">
            <button class="sms-btn-secondary">Search</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="sms-table-th">Login ID</th>
                        <th class="sms-table-th">Name &amp; Contact</th>
                        <th class="sms-table-th">Qualification</th>
                        <th class="sms-table-th">Password Status</th>
                        <th class="sms-table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $t)
                    <tr>
                        <td class="sms-table-td font-mono text-xs font-bold text-[#0c2340] dark:text-amber-300">{{ $t->teacher_code }}</td>
                        <td class="sms-table-td">
                            <a href="{{ route('teachers.show', $t) }}" class="font-semibold text-blue-800 dark:text-amber-300 hover:underline">{{ $t->full_name }}</a>
                            <div class="text-xs text-slate-500">{{ $t->phone }} · {{ $t->email }}</div>
                        </td>
                        <td class="sms-table-td text-xs">{{ $t->qualification ?? '-' }} ({{ $t->experience_years }} yrs)</td>
                        <td class="sms-table-td">
                            @if($t->user?->must_change_password)
                                <x-badge type="warning">Temp Password</x-badge>
                            @else
                                <x-badge type="success">Updated</x-badge>
                            @endif
                        </td>
                        <td class="sms-table-td text-right space-x-2 text-xs">
                            <a href="{{ route('teachers.show', $t) }}" class="text-blue-800 dark:text-amber-400 font-semibold hover:underline">Manage</a>
                            <form id="del-tch-{{ $t->id }}" action="{{ route('teachers.destroy', $t) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del-tch-{{ $t->id }}')" class="text-rose-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $teachers->links() }}</div>
    </div>
</div>
@endsection
