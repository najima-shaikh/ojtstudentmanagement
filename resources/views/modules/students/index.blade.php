@extends('layouts.app')
@section('title', 'Students')
@section('breadcrumb', 'People / Student Management')

@section('content')
<x-page-header title="Student Management" subtitle="Manage students across Classes 5th to 10th, promotions, and Excel import/export.">
    <x-slot:actions>
        <a href="{{ route('students.export') }}" class="sms-btn-secondary"><i data-lucide="download" class="w-4 h-4"></i> Export Excel</a>
        <a href="{{ route('students.create') }}" class="sms-btn-primary"><i data-lucide="user-plus" class="w-4 h-4"></i> Add Student</a>
    </x-slot:actions>
</x-page-header>

<!-- Filters & Excel Import -->
<div class="sms-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, UID, Adm No..." class="sms-input w-48">
        <select name="class_id" class="sms-input w-36">
            <option value="">All Classes</option>
            @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" class="sms-input w-32">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="transferred" {{ request('status') === 'transferred' ? 'selected' : '' }}>Transferred</option>
        </select>
        <button class="sms-btn-secondary">Filter</button>
    </form>

    <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
        @csrf
        <input type="file" name="file" accept=".xlsx" required class="text-xs file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:text-xs">
        <button class="sms-btn-secondary text-xs"><i data-lucide="upload" class="w-3.5 h-3.5"></i> Import XLSX</button>
    </form>
</div>

<!-- Students Table + Bulk Promotion -->
<form action="{{ route('students.promote') }}" method="POST" class="sms-card overflow-hidden">
    @csrf
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th w-8"><input type="checkbox" onclick="document.querySelectorAll('.stu-chk').forEach(c => c.checked = this.checked)" class="rounded text-brand-600"></th>
                    <th class="sms-table-th">Student</th>
                    <th class="sms-table-th">UID / Adm No</th>
                    <th class="sms-table-th">Class & Div</th>
                    <th class="sms-table-th">Roll No</th>
                    <th class="sms-table-th">Parent</th>
                    <th class="sms-table-th">Status</th>
                    <th class="sms-table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td class="sms-table-td"><input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="stu-chk rounded text-brand-600"></td>
                    <td class="sms-table-td">
                        <a href="{{ route('students.show', $s) }}" class="font-semibold text-brand-600 hover:underline">{{ $s->full_name }}</a>
                        <div class="text-xs text-slate-500">{{ ucfirst($s->gender) }} · {{ $s->dob?->format('d M Y') }}</div>
                    </td>
                    <td class="sms-table-td font-mono text-xs">
                        <div>{{ $s->student_uid }}</div>
                        <div class="text-slate-400">{{ $s->admission_number }}</div>
                    </td>
                    <td class="sms-table-td">{{ $s->currentClass->name ?? '-' }} {{ $s->currentDivision->name ?? '' }}</td>
                    <td class="sms-table-td font-semibold">{{ $s->roll_number ?? '-' }}</td>
                    <td class="sms-table-td text-xs">
                        @if($s->parents->first())
                            <div>{{ $s->parents->first()->full_name }}</div>
                            <div class="text-slate-400">{{ $s->parents->first()->phone }}</div>
                        @else - @endif
                    </td>
                    <td class="sms-table-td">
                        <x-badge :type="$s->status === 'active' ? 'success' : 'warning'">{{ ucfirst($s->status) }}</x-badge>
                    </td>
                    <td class="sms-table-td text-right space-x-2 text-xs">
                        <a href="{{ route('students.show', $s) }}" class="text-brand-600 hover:underline">Profile</a>
                        <a href="{{ route('students.edit', $s) }}" class="text-slate-600 dark:text-slate-300 hover:underline">Edit</a>
                        <a href="{{ route('students.id-card', $s) }}" class="text-emerald-600 hover:underline">ID Card</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="sms-table-td text-center py-8 text-slate-500">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4 bg-slate-50/60 dark:bg-slate-800/30">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="font-semibold text-slate-600 dark:text-slate-300">Promote Selected To:</span>
            <select name="target_academic_year_id" class="sms-input w-32 py-1 text-xs">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                @endforeach
            </select>
            <select name="target_class_id" class="sms-input w-32 py-1 text-xs">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="target_division_id" class="sms-input w-28 py-1 text-xs">
                @foreach($classes->flatMap->divisions as $d)
                    <option value="{{ $d->id }}">{{ $d->schoolClass->name ?? '' }} - {{ $d->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="sms-btn-primary py-1.5 text-xs">Promote Selected</button>
        </div>
        <div>{{ $students->links() }}</div>
    </div>
</form>
@endsection
