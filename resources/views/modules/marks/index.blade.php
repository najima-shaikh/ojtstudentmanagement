@extends('layouts.app')
@section('title', 'Marks Entry')
@section('breadcrumb', 'Academics / Marks Management')

@section('content')
<x-page-header title="Marks & Assessment Entry" subtitle="Enter written, practical, oral, and internal marks with automatic grade calculation." />

<div class="sms-card p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="sms-label">Examination</label>
            <select name="examination_id" class="sms-input w-64" onchange="this.form.submit()">
                @foreach($examinations as $ex)
                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="sms-label">Class & Subject Paper</label>
            <select name="exam_subject_id" class="sms-input w-72" onchange="this.form.submit()">
                @foreach($examSubjects as $es)
                    <option value="{{ $es->id }}" {{ $examSubjectId == $es->id ? 'selected' : '' }}>{{ $es->schoolClass->name ?? '' }} — {{ $es->subject->name ?? '' }} (Max: {{ $es->max_marks }})</option>
                @endforeach
            </select>
        </div>
    </form>
</div>

@if($selectedExamSubject)
<form action="{{ route('marks.store') }}" method="POST" class="sms-card p-5">
    @csrf
    <input type="hidden" name="exam_subject_id" value="{{ $selectedExamSubject->id }}">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Roll</th>
                    <th class="sms-table-th">Student</th>
                    <th class="sms-table-th">Written</th>
                    <th class="sms-table-th">Practical</th>
                    <th class="sms-table-th">Oral</th>
                    <th class="sms-table-th">Internal</th>
                    <th class="sms-table-th">Total / Grade</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                @php $m = $existingMarks[$s->id] ?? null; @endphp
                <tr>
                    <td class="sms-table-td font-semibold">{{ $s->roll_number }}</td>
                    <td class="sms-table-td">{{ $s->full_name }}</td>
                    <td class="sms-table-td"><input type="number" step="0.5" name="marks[{{ $s->id }}][written]" value="{{ $m->written_marks ?? 0 }}" class="sms-input w-20 text-xs"></td>
                    <td class="sms-table-td"><input type="number" step="0.5" name="marks[{{ $s->id }}][practical]" value="{{ $m->practical_marks ?? 0 }}" class="sms-input w-20 text-xs"></td>
                    <td class="sms-table-td"><input type="number" step="0.5" name="marks[{{ $s->id }}][oral]" value="{{ $m->oral_marks ?? 0 }}" class="sms-input w-20 text-xs"></td>
                    <td class="sms-table-td"><input type="number" step="0.5" name="marks[{{ $s->id }}][internal]" value="{{ $m->internal_marks ?? 0 }}" class="sms-input w-20 text-xs"></td>
                    <td class="sms-table-td text-xs font-semibold">
                        @if($m)
                            {{ $m->total_marks }} ({{ $m->percentage }}% · {{ $m->grade }})
                            <x-badge :type="$m->is_passed ? 'success' : 'danger'">{{ $m->is_passed ? 'Pass' : 'Fail' }}</x-badge>
                        @else - @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4"><button class="sms-btn-primary">Save & Calculate Grades</button></div>
</form>
@endif
@endsection
