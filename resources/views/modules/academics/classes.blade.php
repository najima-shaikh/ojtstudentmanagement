@extends('layouts.app')
@section('title', 'Classes & Divisions')
@section('breadcrumb', 'Academics / Classes & Divisions')

@section('content')
<x-page-header title="Classes & Divisions (5th to 10th)" subtitle="Manage classes, divisions, room numbers, and subject mappings." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Add Class</h2>
        <form action="{{ route('academics.classes.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Class Name</label><input type="text" name="name" placeholder="Class 5th" required class="sms-input"></div>
            <div><label class="sms-label">Numeric Level</label><input type="number" name="numeric_level" min="5" max="10" required class="sms-input"></div>
            <button class="sms-btn-primary w-full">Add Class</button>
        </form>
    </div>

    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Add Division</h2>
        <form action="{{ route('academics.divisions.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="sms-label">Class</label>
                <select name="school_class_id" required class="sms-input">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Division Name</label><input type="text" name="name" placeholder="A" required class="sms-input"></div>
                <div><label class="sms-label">Capacity</label><input type="number" name="capacity" value="40" required class="sms-input"></div>
            </div>
            <div><label class="sms-label">Room Number</label><input type="text" name="room_number" placeholder="R-101" class="sms-input"></div>
            <button class="sms-btn-primary w-full">Save Division</button>
        </form>
    </div>

    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Quick Overview</h2>
        <p class="text-xs text-slate-500 mb-3">Total Classes: <strong>{{ $classes->count() }}</strong></p>
        <p class="text-xs text-slate-500">Total Active Subjects: <strong>{{ $subjects->count() }}</strong></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($classes as $c)
    <div class="sms-card p-5">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-bold text-base">{{ $c->name }}</h3>
                <p class="text-xs text-slate-500">{{ $c->students_count }} Students enrolled</p>
            </div>
            <x-badge type="brand">Level {{ $c->numeric_level }}</x-badge>
        </div>

        <div class="mb-4">
            <p class="text-xs font-semibold uppercase text-slate-400 mb-2">Divisions</p>
            <div class="flex flex-wrap gap-2">
                @foreach($c->divisions as $d)
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-xs">
                        <strong>Div {{ $d->name }}</strong> (Cap: {{ $d->capacity }}{{ $d->room_number ? ' · ' . $d->room_number : '' }})
                        <form action="{{ route('academics.divisions.destroy', $d) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-rose-500 hover:text-rose-700">&times;</button>
                        </form>
                    </span>
                @endforeach
            </div>
        </div>

        <form action="{{ route('academics.classes.subjects', $c) }}" method="POST">
            @csrf
            <p class="text-xs font-semibold uppercase text-slate-400 mb-2">Assigned Subjects</p>
            <div class="grid grid-cols-2 gap-1.5 mb-3 max-h-36 overflow-y-auto">
                @foreach($subjects as $sub)
                    <label class="inline-flex items-center gap-2 text-xs">
                        <input type="checkbox" name="subject_ids[]" value="{{ $sub->id }}" {{ $c->subjects->contains('id', $sub->id) ? 'checked' : '' }} class="rounded text-brand-600">
                        <span>{{ $sub->name }}</span>
                    </label>
                @endforeach
            </div>
            <button class="sms-btn-secondary text-xs py-1.5">Update Subjects</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
