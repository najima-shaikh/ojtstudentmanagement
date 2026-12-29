@extends('layouts.app')
@section('title', 'Homework Submissions')
@section('breadcrumb', 'Homework / Submissions')

@section('content')
<x-page-header :title="$homework->title" :subtitle="($homework->schoolClass->name ?? '') . ' · ' . ($homework->subject->name ?? '') . ' · Max Marks: ' . $homework->max_marks" />
<div class="sms-card p-5">
    <table class="w-full text-left border-collapse">
        <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Submitted</th><th class="sms-table-th">Answer / File</th><th class="sms-table-th">Grade</th></tr></thead>
        <tbody>
            @forelse($homework->submissions as $sub)
            <tr>
                <td class="sms-table-td font-medium">{{ $sub->student->full_name }}</td>
                <td class="sms-table-td text-xs">{{ $sub->submitted_at?->format('d M Y H:i') }} <x-badge :type="$sub->status === 'late' ? 'warning' : 'success'">{{ ucfirst($sub->status) }}</x-badge></td>
                <td class="sms-table-td text-xs">
                    <p>{{ $sub->submission_text }}</p>
                    @if($sub->file_path)<a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-brand-600 hover:underline">View Attachment</a>@endif
                </td>
                <td class="sms-table-td">
                    <form action="{{ route('homework.grade', $sub) }}" method="POST" class="flex gap-1">
                        @csrf
                        <input type="number" step="0.5" name="marks_obtained" value="{{ $sub->marks_obtained }}" max="{{ $homework->max_marks }}" placeholder="Marks" class="sms-input w-20 text-xs" required>
                        <input type="text" name="teacher_feedback" value="{{ $sub->teacher_feedback }}" placeholder="Feedback" class="sms-input w-36 text-xs">
                        <button class="sms-btn-primary text-xs py-1">Save</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="sms-table-td text-center text-slate-500">No submissions yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
