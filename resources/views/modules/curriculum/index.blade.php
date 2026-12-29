@extends('layouts.app')
@section('title', 'Curriculum & Syllabus')
@section('breadcrumb', 'Academics / Curriculum & Syllabus')

@section('content')
<x-page-header title="Curriculum &amp; Syllabus (SPPU-Structured Units)" subtitle="Class 5th to 10th syllabus organized across 6 core subjects with Unit objectives, key topics, and completion tracking." />

<!-- Filter Bar -->
<div class="sms-card p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap items-center gap-2.5">
        <select name="class_id" class="sms-input w-40 py-2 text-xs font-semibold" onchange="this.form.submit()">
            <option value="">All Classes (5th–10th)</option>
            @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="subject_id" class="sms-input w-48 py-2 text-xs font-semibold" onchange="this.form.submit()">
            <option value="">All Subjects</option>
            @foreach($subjects as $s)
                <option value="{{ $s->id }}" {{ $subjectId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
            @endforeach
        </select>
        <button class="sms-btn-secondary py-2 text-xs">Filter</button>
        @if($classId || $subjectId)
            <a href="{{ route('curriculum.index') }}" class="text-xs font-semibold text-rose-600 hover:underline px-2">Reset</a>
        @endif
    </form>
    <span class="text-xs font-semibold text-slate-500">Showing {{ $chapters->total() }} syllabus units</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <!-- Left Forms -->
    <div class="sms-card p-5 space-y-6 lg:col-span-4 h-fit">
        <div>
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-3">Add Syllabus Unit / Chapter</h2>
            <form action="{{ route('curriculum.chapters.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <select name="school_class_id" class="sms-input">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                <select name="subject_id" class="sms-input">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                <input type="number" name="chapter_number" placeholder="Unit / Chapter #" min="1" required class="sms-input">
                <input type="text" name="title" placeholder="Unit Title" required class="sms-input">
                <textarea name="learning_objectives" rows="2" placeholder="Learning Objectives" class="sms-input"></textarea>
                <textarea name="topics" rows="2" placeholder="Key Topics (comma separated)" class="sms-input"></textarea>
                <button class="sms-btn-primary w-full">Add Unit</button>
            </form>
        </div>
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-3">Upload Study Material</h2>
            <form action="{{ route('curriculum.materials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                @csrf
                <select name="school_class_id" class="sms-input">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                <select name="subject_id" class="sms-input">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                <input type="text" name="title" placeholder="Material Title" required class="sms-input">
                <select name="material_type" class="sms-input"><option value="pdf">PDF</option><option value="notes">Notes</option><option value="worksheet">Worksheet</option></select>
                <input type="file" name="file" required class="text-xs">
                <button class="sms-btn-secondary w-full">Upload Material</button>
            </form>
        </div>
    </div>

    <!-- Right Syllabus Units List -->
    <div class="sms-card p-5 lg:col-span-8">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4">Structured Syllabus Progress</h2>
        <div class="space-y-3.5">
            @forelse($chapters as $ch)
            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 space-y-2.5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-1 max-w-xl">
                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                            <x-badge type="brand">{{ $ch->schoolClass->name ?? '' }}</x-badge>
                            <x-badge type="info">{{ $ch->subject->name ?? '' }}</x-badge>
                            <span class="text-slate-400">Faculty: {{ $ch->teacher->full_name ?? 'Assigned' }}</span>
                        </div>
                        <div class="font-bold text-sm text-[#0c2340] dark:text-white">{{ $ch->title }}</div>
                        @if($ch->learning_objectives)
                            <p class="text-xs text-slate-600 dark:text-slate-300"><strong>Objective:</strong> {{ $ch->learning_objectives }}</p>
                        @endif
                        @if($ch->topics)
                            <p class="text-[11px] text-slate-500 dark:text-slate-400"><strong>Topics:</strong> {{ $ch->topics }}</p>
                        @endif
                    </div>

                    <form action="{{ route('curriculum.chapters.progress', $ch) }}" method="POST" class="flex items-center gap-2 shrink-0">
                        @csrf
                        <select name="status" class="sms-input w-28 py-1 text-xs">
                            <option value="pending" {{ $ch->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $ch->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $ch->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        <input type="number" name="completion_percentage" value="{{ $ch->completion_percentage }}" min="0" max="100" class="sms-input w-16 py-1 text-xs">
                        <button class="sms-btn-secondary py-1 px-2.5 text-xs">Save</button>
                    </form>
                </div>

                <!-- Visual Progress Bar -->
                <div class="w-full h-1.5 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                    <div class="h-full rounded-full transition-all {{ $ch->status === 'completed' ? 'bg-emerald-500' : ($ch->status === 'in_progress' ? 'bg-amber-500' : 'bg-slate-400') }}" style="width: {{ $ch->completion_percentage }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-500 text-center py-8">No syllabus units found for the selected filter.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $chapters->links() }}</div>
    </div>
</div>
@endsection
