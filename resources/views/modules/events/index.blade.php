@extends('layouts.app')
@section('title', 'School Calendar & Events')
@section('breadcrumb', 'Operations / Events & Calendar')

@section('content')
<x-page-header title="School Calendar & Events" subtitle="Annual Day, Sports Day, National Holidays, PTMs, and Cultural Events." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'principal']))
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Add Event / Holiday</h2>
        <form action="{{ route('events.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="text" name="title" placeholder="Event Title" required class="sms-input">
            <select name="event_type" class="sms-input"><option value="cultural">Cultural</option><option value="sports">Sports</option><option value="holiday">Holiday</option><option value="ptm">PTM</option><option value="academic">Academic</option></select>
            <div class="grid grid-cols-2 gap-2"><input type="date" name="start_date" required class="sms-input"><input type="date" name="end_date" class="sms-input"></div>
            <input type="text" name="venue" placeholder="Venue" class="sms-input">
            <textarea name="description" rows="2" placeholder="Description" class="sms-input"></textarea>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_holiday" value="1" class="rounded text-brand-600"> School Holiday</label>
            <button class="sms-btn-primary w-full">Save Event</button>
        </form>
    </div>
    @endif
    <div class="sms-card p-5 lg:col-span-2">
        <div class="space-y-3">
            @foreach($events as $ev)
            <div class="p-3 rounded-lg border border-slate-200 dark:border-slate-800 flex justify-between items-center text-xs">
                <div>
                    <x-badge :type="$ev->is_holiday ? 'danger' : 'brand'">{{ $ev->is_holiday ? 'Holiday' : ucfirst($ev->event_type) }}</x-badge>
                    <strong class="ml-2 text-sm">{{ $ev->title }}</strong>
                    <div class="text-slate-500 mt-1">{{ $ev->start_date->format('d M Y') }} · {{ $ev->venue ?? 'Campus' }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</div>
@endsection
