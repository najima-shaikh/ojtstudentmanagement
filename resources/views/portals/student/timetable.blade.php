@extends('layouts.app')
@section('title', 'My Timetable')
@section('breadcrumb', 'Student Portal / Timetable')

@section('content')
<x-page-header title="My Weekly Class Timetable" :subtitle="($student->currentClass->name ?? '') . ' — Division ' . ($student->currentDivision->name ?? '') . ' (' . ($student->currentAcademicYear->name ?? '') . ')'">
    <x-slot:actions>
        @if($student->current_class_id && $student->current_division_id)
            <a href="{{ route('timetable.pdf', ['class_id' => $student->current_class_id, 'division_id' => $student->current_division_id]) }}" class="sms-btn-primary">
                <i data-lucide="download" class="w-4 h-4"></i> Download PDF
            </a>
        @endif
        <button type="button" onclick="window.print()" class="sms-btn-secondary">
            <i data-lucide="printer" class="w-4 h-4"></i> Print
        </button>
    </x-slot:actions>
</x-page-header>

@php
    $allSlots = collect($slots)->flatten();
    $periods = $allSlots->pluck('period_number')->unique()->sort()->values();
    if ($periods->isEmpty()) { $periods = collect([1,2,3,4,5,6]); }
    $matrix = [];
    $periodTimes = [];
    foreach ($allSlots as $sl) {
        $matrix[$sl->period_number][$sl->day_of_week] = $sl;
        if (!isset($periodTimes[$sl->period_number])) {
            $periodTimes[$sl->period_number] = substr($sl->start_time, 0, 5) . ' - ' . substr($sl->end_time, 0, 5);
        }
    }
@endphp

<div class="sms-card overflow-hidden">
    <div class="px-5 py-3.5 bg-[#0c2340] text-white flex items-center justify-between">
        <span class="font-bold text-sm">{{ $student->currentClass->name ?? '' }} Division {{ $student->currentDivision->name ?? '' }} — Mon to Sat</span>
        <span class="text-[11px] text-amber-300 font-semibold">Room {{ $allSlots->firstWhere('room_number', '!=', null)?->room_number ?? 'TBA' }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px]">
            <thead>
                <tr>
                    <th class="sms-table-th w-32">Period / Time</th>
                    @foreach($days as $day)
                        <th class="sms-table-th text-center">{{ ucfirst($day) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($periods as $p)
                <tr>
                    <td class="sms-table-td bg-slate-50/70 dark:bg-slate-800/40">
                        <div class="font-bold text-xs text-[#0c2340] dark:text-amber-300">Period {{ $p }}</div>
                        <div class="text-[11px] text-slate-500">{{ $periodTimes[$p] ?? '-' }}</div>
                    </td>
                    @foreach($days as $day)
                        @php $slot = $matrix[$p][$day] ?? null; @endphp
                        <td class="sms-table-td border-l border-slate-100 dark:border-slate-800 p-2 align-top">
                            @if($slot && $slot->is_break)
                                <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-center">
                                    <div class="text-xs font-bold text-amber-700 dark:text-amber-300">RECESS / BREAK</div>
                                </div>
                            @elseif($slot)
                                <div class="p-2.5 rounded-xl bg-blue-50/70 dark:bg-slate-800 border border-blue-100 dark:border-slate-700">
                                    <div class="font-bold text-xs text-[#0c2340] dark:text-white">{{ $slot->subject->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ $slot->teacher->full_name ?? 'Faculty' }}</div>
                                </div>
                            @else
                                <div class="h-12 flex items-center justify-center text-[11px] text-slate-300">-</div>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
