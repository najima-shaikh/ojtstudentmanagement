@extends('layouts.app')
@section('title', 'Parent-Teacher Meetings')
@section('breadcrumb', 'Operations / PTM')
@section('content')
<x-page-header title="Parent-Teacher Meetings" subtitle="Schedule and track parent-teacher meetings." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Schedule / Request Meeting</h2>
        <form action="{{ route('ptm.store') }}" method="POST" class="space-y-3">
            @csrf
            <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
            <select name="teacher_id" class="sms-input">@foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->full_name }}</option>@endforeach</select>
            <div class="grid grid-cols-2 gap-2"><input type="date" name="meeting_date" required class="sms-input"><input type="time" name="meeting_time" required class="sms-input"></div>
            <input type="text" name="purpose" placeholder="Purpose of meeting" required class="sms-input">
            <button class="sms-btn-primary w-full">Submit</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student / Parent</th><th class="sms-table-th">Teacher</th><th class="sms-table-th">Date & Time</th><th class="sms-table-th">Purpose</th><th class="sms-table-th">Status</th></tr></thead>
            <tbody>
                @foreach($meetings as $m)
                <tr>
                    <td class="sms-table-td font-medium">{{ $m->student->full_name ?? '' }} <div class="text-slate-400">{{ $m->parent->full_name ?? '' }}</div></td>
                    <td class="sms-table-td">{{ $m->teacher->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $m->meeting_date->format('d M Y') }} {{ $m->meeting_time }}</td>
                    <td class="sms-table-td">{{ $m->purpose }}</td>
                    <td class="sms-table-td"><x-badge type="brand">{{ ucfirst($m->status) }}</x-badge></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $meetings->links() }}</div>
    </div>
</div>
@endsection
