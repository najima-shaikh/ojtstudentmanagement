@extends('layouts.app')
@section('title', 'Attendance')
@section('breadcrumb', 'Academics / Attendance Management')

@section('content')
<x-page-header title="Attendance Management" subtitle="Mark daily class attendance, scan QR Student IDs, and monitor low attendance alerts." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="sms-card p-5 lg:col-span-2">
        <form method="GET" class="flex flex-wrap items-end gap-3 mb-4">
            <div>
                <label class="sms-label">Class</label>
                <select name="class_id" class="sms-input w-36" onchange="this.form.submit()">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Division</label>
                <select name="division_id" class="sms-input w-28" onchange="this.form.submit()">
                    @foreach($classes->firstWhere('id', $classId)?->divisions ?? [] as $d)
                        <option value="{{ $d->id }}" {{ $divisionId == $d->id ? 'selected' : '' }}>Div {{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Date</label>
                <input type="date" name="date" value="{{ $date }}" class="sms-input w-40" onchange="this.form.submit()">
            </div>
        </form>

        <form action="{{ route('attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="division_id" value="{{ $divisionId }}">
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="sms-table-th">Roll</th>
                            <th class="sms-table-th">Student</th>
                            <th class="sms-table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                        @php $cur = $existing[$s->id] ?? 'present'; @endphp
                        <tr>
                            <td class="sms-table-td font-semibold">{{ $s->roll_number }}</td>
                            <td class="sms-table-td">{{ $s->full_name }} <span class="text-xs text-slate-400">({{ $s->student_uid }})</span></td>
                            <td class="sms-table-td">
                                <div class="flex flex-wrap gap-3 text-xs">
                                    @foreach(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'half_day' => 'Half Day'] as $val => $lbl)
                                        <label class="inline-flex items-center gap-1.5">
                                            <input type="radio" name="attendance[{{ $s->id }}]" value="{{ $val }}" {{ $cur === $val ? 'checked' : '' }} class="text-brand-600">
                                            <span>{{ $lbl }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="sms-table-td text-center text-slate-500">No students in selected class/division.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students->isNotEmpty())
                <div class="mt-4"><button class="sms-btn-primary">Save Attendance</button></div>
            @endif
        </form>
    </div>

    <div class="space-y-6">
        <div class="sms-card p-5">
            <h2 class="text-sm font-semibold mb-3 flex items-center gap-2"><i data-lucide="qr-code" class="w-4 h-4 text-brand-600"></i> QR Code Quick Attendance</h2>
            <form action="{{ route('attendance.qr') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="student_uid" placeholder="Scan or Enter Student UID (e.g. STU20260001)" required class="sms-input">
                <button class="sms-btn-primary w-full">Mark Present via QR</button>
            </form>
        </div>

        <div class="sms-card p-5">
            <h2 class="text-sm font-semibold mb-3 text-rose-600">Low Attendance Alerts (&lt; {{ $minPct }}%)</h2>
            <div class="space-y-2 text-xs">
                @forelse($lowAttendanceStudents as $ls)
                    <div class="p-2.5 rounded-lg bg-rose-50 dark:bg-rose-950/30 flex justify-between">
                        <span class="font-medium">{{ $ls->full_name }}</span>
                        <span class="font-bold text-rose-600">{{ round(($ls->present_days / $ls->total_days) * 100, 1) }}%</span>
                    </div>
                @empty
                    <p class="text-slate-500">All students meet the minimum attendance threshold.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
