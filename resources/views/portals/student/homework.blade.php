@extends('layouts.app')
@section('title', 'My Homework')
@section('breadcrumb', 'Student Portal / Homework')
@section('content')
<x-page-header title="Homework & Assignments" subtitle="View assignments and submit your work online." />
<div class="space-y-4">
    @foreach($homeworks as $hw)
    @php $sub = $hw->submissions->first(); @endphp
    <div class="sms-card p-5">
        <div class="flex flex-wrap justify-between gap-2 mb-2">
            <div>
                <x-badge type="brand">{{ $hw->subject->name ?? '' }}</x-badge>
                <span class="text-xs text-slate-400 ml-2">Due: {{ $hw->due_date->format('d M Y') }} · Max Marks: {{ $hw->max_marks }}</span>
                <h3 class="font-bold text-base mt-1">{{ $hw->title }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $hw->description }}</p>
            </div>
            @if($sub)
                <x-badge type="success">{{ ucfirst($sub->status) }} {{ $sub->marks_obtained !== null ? '· ' . $sub->marks_obtained . '/' . $hw->max_marks : '' }}</x-badge>
            @endif
        </div>
        <form action="{{ route('portal.student.homework.submit', $hw) }}" method="POST" enctype="multipart/form-data" class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-2 items-center">
            @csrf
            <input type="text" name="submission_text" value="{{ $sub->submission_text ?? '' }}" placeholder="Write answer or notes..." class="sms-input flex-1 min-w-[200px]">
            <input type="file" name="file" class="text-xs">
            <button class="sms-btn-primary text-xs">{{ $sub ? 'Update Submission' : 'Submit Assignment' }}</button>
        </form>
    </div>
    @endforeach
    {{ $homeworks->links() }}
</div>
@endsection
