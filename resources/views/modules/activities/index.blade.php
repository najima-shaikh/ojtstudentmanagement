@extends('layouts.app')
@section('title', 'Curricular & Co-Curricular Activities')
@section('breadcrumb', 'Student Life / Activities')

@section('content')
<x-page-header title="Curricular & Co-Curricular Activities" subtitle="Manage academic projects, competitions, cultural events, and student participation." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Create Activity</h2>
        <form action="{{ route('activities.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Title</label><input type="text" name="title" required class="sms-input" placeholder="Science Exhibition 2026"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Type</label><select name="activity_type" class="sms-input"><option value="curricular">Curricular</option><option value="co_curricular">Co-Curricular</option></select></div>
                <div><label class="sms-label">Category</label><input type="text" name="category" required class="sms-input" placeholder="Science Project / Debate"></div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Date</label><input type="date" name="activity_date" required class="sms-input"></div>
                <div><label class="sms-label">Venue</label><input type="text" name="venue" class="sms-input" placeholder="Auditorium"></div>
            </div>
            <div><label class="sms-label">Class (Optional)</label><select name="school_class_id" class="sms-input"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="sms-label">Description</label><textarea name="description" rows="2" class="sms-input"></textarea></div>
            <button class="sms-btn-primary w-full">Create Activity</button>
        </form>
    </div>

    <div class="space-y-4 lg:col-span-2">
        @foreach($activities as $act)
        <div class="sms-card p-5">
            <div class="flex justify-between items-start gap-2 mb-2">
                <div>
                    <x-badge :type="$act->activity_type === 'curricular' ? 'info' : 'brand'">{{ str_replace('_', ' ', ucfirst($act->activity_type)) }}</x-badge>
                    <span class="text-xs text-slate-400 ml-2">{{ $act->category }} · {{ $act->activity_date->format('d M Y') }}</span>
                    <h3 class="font-bold text-base mt-1">{{ $act->title }}</h3>
                </div>
                <span class="text-xs text-slate-500">{{ $act->participants_count }} Participants</span>
            </div>
            <form action="{{ route('activities.participants', $act) }}" method="POST" class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                @csrf
                <select name="student_id" class="sms-input w-48 text-xs">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
                <input type="text" name="position" placeholder="Position (1st, 2nd...)" class="sms-input w-32 text-xs">
                <input type="text" name="marks_or_score" placeholder="Score" class="sms-input w-24 text-xs">
                <button class="sms-btn-secondary text-xs">Add Participant</button>
            </form>
        </div>
        @endforeach
        {{ $activities->links() }}
    </div>
</div>
@endsection
