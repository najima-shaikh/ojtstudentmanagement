@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('breadcrumb', 'Student Portal / Dashboard')

@section('content')
<!-- Student Welcome Banner -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#07192e] via-[#0c2340] to-[#12345e] text-white p-6 sm:p-8 mb-6 shadow-lg">
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/35 text-amber-300 text-[11px] font-bold uppercase tracking-wider mb-2">
                Student Portal
            </span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold">Welcome back, {{ $student->full_name }}</h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">{{ $student->currentClass->name ?? '' }} {{ $student->currentDivision->name ?? '' }} · Roll No: {{ $student->roll_number ?? '-' }} · UID: {{ $student->student_uid }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('portal.student.timetable') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">My Timetable</a>
            <a href="{{ route('portal.student.homework') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold transition">My Homework</a>
            <a href="{{ route('portal.student.results') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">My Results</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card title="Attendance" :value="$attPct . '%'" icon="calendar-check" color="emerald" :subtitle="$attPresent . ' / ' . $attTotal . ' Days Present'" />
    <x-stat-card title="Latest Result" :value="$latestResult ? $latestResult->percentage . '%' : 'N/A'" icon="award" color="brand" :subtitle="$latestResult ? 'Grade ' . $latestResult->grade . ' · Rank #' . ($latestResult->rank ?? '-') : 'No exams published'" />
    <x-stat-card title="Pending Homework" :value="$pendingHomework->count()" icon="book-open-check" color="amber" />
    <x-stat-card title="House" :value="$student->houseMemberships->first()?->house->name ?? 'Unassigned'" icon="shield" color="violet" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5 lg:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Pending Homework &amp; Assignments</h2>
            <a href="{{ route('portal.student.homework') }}" class="text-xs font-semibold text-blue-800 dark:text-amber-400 hover:underline">View all →</a>
        </div>
        <div class="space-y-3">
            @forelse($pendingHomework as $hw)
            <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs hover:border-amber-400 transition">
                <div>
                    <div class="font-bold text-slate-900 dark:text-white">{{ $hw->title }}</div>
                    <div class="text-slate-500 mt-0.5">{{ $hw->subject->name ?? '' }} · Due {{ $hw->due_date->format('d M Y') }}</div>
                </div>
                <x-badge :type="$hw->submissions->isNotEmpty() ? 'success' : 'warning'">
                    {{ $hw->submissions->isNotEmpty() ? 'Submitted' : 'Pending' }}
                </x-badge>
            </div>
            @empty
            <p class="text-xs text-slate-500 py-4">No pending homework! Great job.</p>
            @endforelse
        </div>
    </div>

    <div class="sms-card p-5">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-3">Notices &amp; Upcoming Events</h2>
        <div class="space-y-3 text-xs">
            @foreach($notices as $n)
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800">
                    <div class="font-bold">{{ $n->title }}</div>
                    <div class="text-slate-500 mt-1">{{ $n->content }}</div>
                </div>
            @endforeach
            @foreach($events as $e)
                <div class="p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                    <span class="font-bold text-amber-600">{{ $e->start_date->format('d M') }}</span> — {{ $e->title }}
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
