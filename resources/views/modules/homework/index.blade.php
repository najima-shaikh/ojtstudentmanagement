@extends('layouts.app')
@section('title', 'Homework & Assignments')
@section('breadcrumb', 'Academics / Homework')

@section('content')
<x-page-header title="Homework & Assignments" subtitle="Assign homework to classes and grade student submissions." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Assign Homework</h2>
        <form action="{{ route('homework.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div><label class="sms-label">Class</label><select name="school_class_id" class="sms-input">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="sms-label">Subject</label><select name="subject_id" class="sms-input">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div><label class="sms-label">Title</label><input type="text" name="title" required class="sms-input"></div>
            <div><label class="sms-label">Description</label><textarea name="description" rows="3" required class="sms-input"></textarea></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Due Date</label><input type="date" name="due_date" required class="sms-input"></div>
                <div><label class="sms-label">Max Marks</label><input type="number" name="max_marks" value="10" required class="sms-input"></div>
            </div>
            <div><label class="sms-label">Attachment (PDF/Image)</label><input type="file" name="attachment" class="sms-input"></div>
            <button class="sms-btn-primary w-full">Assign Homework</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <div class="space-y-3">
            @foreach($homeworks as $hw)
            <div class="p-4 rounded-lg border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <x-badge type="brand">{{ $hw->schoolClass->name ?? '' }}</x-badge>
                        <x-badge type="info">{{ $hw->subject->name ?? '' }}</x-badge>
                        <span class="text-xs text-slate-400">Due: {{ $hw->due_date->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-semibold mt-1">{{ $hw->title }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $hw->description }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('homework.show', $hw) }}" class="sms-btn-secondary text-xs">Submissions ({{ $hw->submissions_count }})</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $homeworks->links() }}</div>
    </div>
</div>
@endsection
