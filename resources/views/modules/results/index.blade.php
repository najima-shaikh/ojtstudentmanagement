@extends('layouts.app')
@section('title', 'Report Cards & Results')
@section('breadcrumb', 'Academics / Results & Report Cards')

@section('content')
<x-page-header title="Results & Report Cards" subtitle="Generate class-wise ranks and download official PDF report cards." />

<div class="sms-card p-5 mb-6 flex flex-wrap items-end justify-between gap-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="sms-label">Examination</label>
            <select name="examination_id" class="sms-input w-56" onchange="this.form.submit()">
                @foreach($examinations as $ex)<option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="sms-label">Class</label>
            <select name="class_id" class="sms-input w-40" onchange="this.form.submit()">
                <option value="">All Classes</option>
                @foreach($classes as $c)<option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
        </div>
    </form>

    <form action="{{ route('results.generate') }}" method="POST" class="flex flex-wrap gap-2 items-end">
        @csrf
        <select name="examination_id" class="sms-input w-48" required>@foreach($examinations as $ex)<option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>@endforeach</select>
        <select name="class_id" class="sms-input w-36" required>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        <button class="sms-btn-primary">Generate Report Cards</button>
    </form>
</div>

<div class="sms-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Rank</th>
                    <th class="sms-table-th">Student</th>
                    <th class="sms-table-th">Class</th>
                    <th class="sms-table-th">Total Marks</th>
                    <th class="sms-table-th">Percentage / Grade</th>
                    <th class="sms-table-th">Result</th>
                    <th class="sms-table-th text-right">Report Card</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportCards as $rc)
                <tr>
                    <td class="sms-table-td font-bold text-brand-600">#{{ $rc->rank ?? '-' }}</td>
                    <td class="sms-table-td font-medium">{{ $rc->student->full_name }} <span class="text-xs text-slate-400">({{ $rc->student->student_uid }})</span></td>
                    <td class="sms-table-td">{{ $rc->schoolClass->name ?? '' }} {{ $rc->division->name ?? '' }}</td>
                    <td class="sms-table-td">{{ $rc->total_obtained_marks }} / {{ $rc->total_max_marks }}</td>
                    <td class="sms-table-td font-semibold">{{ $rc->percentage }}% ({{ $rc->grade }})</td>
                    <td class="sms-table-td"><x-badge :type="$rc->result_status === 'pass' ? 'success' : 'danger'">{{ strtoupper($rc->result_status) }}</x-badge></td>
                    <td class="sms-table-td text-right"><a href="{{ route('results.pdf', $rc) }}" class="sms-btn-secondary text-xs py-1">Download PDF</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="sms-table-td text-center py-8 text-slate-500">No report cards generated yet. Enter marks first, then click Generate Report Cards.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $reportCards->links() }}</div>
</div>
@endsection
