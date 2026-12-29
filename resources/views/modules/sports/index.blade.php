@extends('layouts.app')
@section('title', 'Sports Management')
@section('breadcrumb', 'Student Life / Sports')

@section('content')
<x-page-header title="Sports Management" subtitle="Organize Cricket, Football, Kabaddi, Kho-Kho, Athletics, and House-based tournaments." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Create Sports Event</h2>
        <form action="{{ route('sports.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Event Title</label><input type="text" name="title" required class="sms-input" placeholder="Inter-House Cricket Cup"></div>
            <div>
                <label class="sms-label">Sport Category</label>
                <select name="sport_category" class="sms-input">
                    @foreach(['Cricket', 'Football', 'Volleyball', 'Kabaddi', 'Kho-Kho', 'Badminton', 'Chess', 'Running', 'Long Jump', 'High Jump', 'Yoga'] as $sp)
                        <option value="{{ $sp }}">{{ $sp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Date</label><input type="date" name="event_date" required class="sms-input"></div>
                <div><label class="sms-label">Venue</label><input type="text" name="venue" class="sms-input" placeholder="Main Ground"></div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="house_based" value="1" checked class="rounded text-brand-600"> House-Based Competition</label>
            <button class="sms-btn-primary w-full">Create Event</button>
        </form>
    </div>

    <div class="space-y-4 lg:col-span-2">
        @foreach($events as $ev)
        <div class="sms-card p-5">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <x-badge type="warning">{{ $ev->sport_category }}</x-badge>
                    <span class="text-xs text-slate-400 ml-2">{{ $ev->event_date->format('d M Y') }} · {{ $ev->venue ?? 'Ground' }}</span>
                    <h3 class="font-bold text-base mt-1">{{ $ev->title }}</h3>
                </div>
            </div>
            <form action="{{ route('sports.participants', $ev) }}" method="POST" class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                @csrf
                <select name="student_id" class="sms-input w-44 text-xs">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
                <select name="house_id" class="sms-input w-32 text-xs"><option value="">House</option>@foreach($houses as $h)<option value="{{ $h->id }}">{{ $h->name }}</option>@endforeach</select>
                <input type="text" name="position" placeholder="Position" class="sms-input w-24 text-xs">
                <button class="sms-btn-secondary text-xs">Register / Update</button>
            </form>
        </div>
        @endforeach
        {{ $events->links() }}
    </div>
</div>
@endsection
