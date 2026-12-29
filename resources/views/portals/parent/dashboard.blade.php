@extends('layouts.app')
@section('title', 'Parent Dashboard')
@section('breadcrumb', 'Parent Portal / Dashboard')

@section('content')
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#07192e] via-[#0c2340] to-[#12345e] text-white p-6 sm:p-8 mb-6 shadow-lg">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/35 text-amber-300 text-[11px] font-bold uppercase tracking-wider mb-2">
        Parent Portal
    </span>
    <h1 class="font-serif-title text-2xl sm:text-3xl font-bold">Welcome, {{ $parent->full_name }}</h1>
    <p class="text-xs sm:text-sm text-slate-300 mt-1">Track your child’s attendance, exam results, homework, and fee receipts in real time.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    @foreach($children as $child)
    <div class="sms-card p-6 border-t-4 border-t-amber-500 flex items-center justify-between gap-4 hover:-translate-y-0.5 transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-navy-900 text-amber-300 flex items-center justify-center font-bold">
                {{ strtoupper(substr($child->full_name, 0, 2)) }}
            </div>
            <div>
                <h3 class="font-bold text-base text-[#0c2340] dark:text-white">{{ $child->full_name }}</h3>
                <p class="text-xs text-slate-500">{{ $child->currentClass->name ?? '' }} {{ $child->currentDivision->name ?? '' }} · Roll {{ $child->roll_number }}</p>
            </div>
        </div>
        <a href="{{ route('portal.parent.children.show', $child) }}" class="sms-btn-primary text-xs">View Progress</a>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-3">School Announcements</h2>
        <div class="space-y-2.5 text-xs">
            @foreach($notices as $n)
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800"><strong>{{ $n->title }}</strong><p class="text-slate-500 mt-1">{{ $n->content }}</p></div>
            @endforeach
        </div>
    </div>
    <div class="sms-card p-5">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-3">Upcoming Events</h2>
        <div class="space-y-2.5 text-xs">
            @foreach($events as $e)
                <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-800"><strong class="text-amber-600">{{ $e->start_date->format('d M Y') }}</strong> — {{ $e->title }}</div>
            @endforeach
        </div>
    </div>
</div>
@endsection
