@extends('layouts.app')
@section('title', $teacher->full_name)
@section('breadcrumb', 'Teachers / Profile & Assignments')

@section('content')
<x-page-header :title="$teacher->full_name" :subtitle="$teacher->teacher_code . ' · ' . ($teacher->qualification ?? '') . ' · ' . $teacher->email" />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Assign Class / Subject</h2>
        <form action="{{ route('teachers.assign', $teacher) }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="sms-label">Class</label>
                <select name="school_class_id" class="sms-input">
                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Division</label>
                <select name="division_id" class="sms-input">
                    @foreach($classes->flatMap->divisions as $d)<option value="{{ $d->id }}">{{ $d->schoolClass->name ?? '' }} - {{ $d->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Subject</label>
                <select name="subject_id" class="sms-input">
                    <option value="">-- Optional --</option>
                    @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_class_teacher" value="1" class="rounded text-brand-600"> Class Teacher</label>
            <button class="sms-btn-primary w-full">Assign</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <h2 class="text-sm font-semibold mb-3">Current Assignments</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Class & Division</th><th class="sms-table-th">Subject</th><th class="sms-table-th">Role</th></tr></thead>
            <tbody>
                @forelse($teacher->assignments as $a)
                <tr>
                    <td class="sms-table-td">{{ $a->schoolClass->name ?? '-' }} {{ $a->division->name ?? '' }}</td>
                    <td class="sms-table-td">{{ $a->subject->name ?? 'General' }}</td>
                    <td class="sms-table-td"><x-badge :type="$a->is_class_teacher ? 'success' : 'slate'">{{ $a->is_class_teacher ? 'Class Teacher' : 'Subject Teacher' }}</x-badge></td>
                </tr>
                @empty
                <tr><td colspan="3" class="sms-table-td text-slate-500">No assignments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
