@extends('layouts.app')
@section('title', 'Timetable Management')
@section('breadcrumb', 'Academics / Timetable')

@section('content')
<x-page-header title="Weekly Timetable Management" subtitle="Clean Period × Day matrix with automatic teacher conflict detection and PDF download.">
    <x-slot:actions>
        @if($viewMode === 'class' && $selectedClass && $divisionId)
            <a href="{{ route('timetable.pdf', ['class_id' => $selectedClass->id, 'division_id' => $divisionId]) }}" class="sms-btn-secondary">
                <i data-lucide="download" class="w-4 h-4"></i> Download PDF
            </a>
        @endif
        <button type="button" onclick="window.print()" class="sms-btn-secondary">
            <i data-lucide="printer" class="w-4 h-4"></i> Print
        </button>
    </x-slot:actions>
</x-page-header>

<div x-data="{
    formDay: 'monday',
    formPeriod: 1,
    formStart: '09:00',
    formEnd: '09:45',
    formBreak: false,
    prefill(day, period) {
        this.formDay = day;
        this.formPeriod = period;
        document.getElementById('timetable-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}" class="space-y-6">

    <!-- Filter Bar (Class View vs Teacher View) -->
    <div class="sms-card p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('timetable.index', ['mode' => 'class', 'class_id' => $selectedClass?->id, 'division_id' => $divisionId]) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $viewMode === 'class' ? 'bg-[#0c2340] text-amber-300 shadow' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Class Timetable
            </a>
            <a href="{{ route('timetable.index', ['mode' => 'teacher', 'teacher_id' => $teacherId]) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $viewMode === 'teacher' ? 'bg-[#0c2340] text-amber-300 shadow' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                Teacher Timetable
            </a>
        </div>

        @if($viewMode === 'class')
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="mode" value="class">
                <select name="class_id" class="sms-input w-40 py-2 text-xs font-semibold" onchange="this.form.submit()">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $selectedClass?->id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="division_id" class="sms-input w-32 py-2 text-xs font-semibold" onchange="this.form.submit()">
                    @foreach($selectedClass?->divisions ?? [] as $d)
                        <option value="{{ $d->id }}" {{ $divisionId == $d->id ? 'selected' : '' }}>Division {{ $d->name }}</option>
                    @endforeach
                </select>
            </form>
        @else
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="mode" value="teacher">
                <select name="teacher_id" class="sms-input w-64 py-2 text-xs font-semibold" onchange="this.form.submit()">
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ $teacherId == $t->id ? 'selected' : '' }}>{{ $t->full_name }} ({{ $t->teacher_code }})</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    <!-- Visual Weekly Matrix Table -->
    <div class="sms-card overflow-hidden">
        <div class="px-5 py-3.5 bg-[#0c2340] text-white flex items-center justify-between">
            <h2 class="font-bold text-sm">
                @if($viewMode === 'class')
                    {{ $selectedClass->name ?? '' }} — Division {{ $selectedClass?->divisions->firstWhere('id', (int)$divisionId)?->name ?? '' }} Weekly Timetable
                @else
                    {{ $selectedTeacher->full_name ?? 'Teacher' }} — Weekly Teaching Schedule
                @endif
            </h2>
            <span class="text-[11px] text-amber-300 font-semibold">Click any empty cell to add a period</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[820px]">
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
                        <td class="sms-table-td bg-slate-50/70 dark:bg-slate-800/40 align-middle">
                            <div class="font-bold text-xs text-[#0c2340] dark:text-amber-300">Period {{ $p }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $periodTimes[$p] ?? '-' }}</div>
                        </td>
                        @foreach($days as $day)
                            @php $slot = $matrix[$p][$day] ?? null; @endphp
                            <td class="sms-table-td align-top border-l border-slate-100 dark:border-slate-800 p-2">
                                @if($slot)
                                    @if($slot->is_break)
                                        <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-center">
                                            <div class="text-xs font-bold text-amber-700 dark:text-amber-300">RECESS / BREAK</div>
                                            <div class="text-[10px] text-amber-600/80 mt-0.5">{{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }}</div>
                                        </div>
                                    @else
                                        <div class="group relative p-2.5 rounded-xl bg-blue-50/70 dark:bg-slate-800 border border-blue-100 dark:border-slate-700 hover:border-amber-400 transition">
                                            <div class="font-bold text-xs text-[#0c2340] dark:text-white pr-4">{{ $slot->subject->name ?? 'Subject' }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                                @if($viewMode === 'class')
                                                    {{ $slot->teacher->full_name ?? 'TBA' }}
                                                @else
                                                    {{ $slot->schoolClass->name ?? '' }} {{ $slot->division->name ?? '' }}
                                                @endif
                                            </div>
                                            @if($slot->room_number)
                                                <span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-white dark:bg-slate-900 text-[10px] font-semibold text-slate-500">Rm {{ $slot->room_number }}</span>
                                            @endif
                                            <form action="{{ route('timetable.destroy', $slot) }}" method="POST" class="absolute top-1.5 right-1.5 opacity-0 group-hover:opacity-100 transition">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-5 h-5 rounded-full bg-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white text-xs leading-none flex items-center justify-center" title="Remove">&times;</button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    @if($viewMode === 'class')
                                        <button type="button" @click="prefill('{{ $day }}', {{ $p }})" class="w-full h-16 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 hover:border-amber-400 hover:bg-amber-50/30 text-[11px] text-slate-400 hover:text-amber-600 transition flex items-center justify-center">
                                            + Assign
                                        </button>
                                    @else
                                        <div class="h-16 flex items-center justify-center text-[11px] text-slate-300">Free</div>
                                    @endif
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add / Update Period Form -->
    @if($viewMode === 'class')
    <div id="timetable-form" class="sms-card p-6">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4 flex items-center gap-2">
            <i data-lucide="calendar-plus" class="w-4 h-4 text-amber-500"></i> Add / Update Timetable Period
        </h2>
        <form action="{{ route('timetable.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @csrf
            <input type="hidden" name="school_class_id" value="{{ $selectedClass?->id }}">
            <input type="hidden" name="division_id" value="{{ $divisionId }}">

            <div>
                <label class="sms-label">Day</label>
                <select name="day_of_week" x-model="formDay" class="sms-input">
                    @foreach($days as $day)
                        <option value="{{ $day }}">{{ ucfirst($day) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Period #</label>
                <input type="number" name="period_number" x-model="formPeriod" min="1" max="10" class="sms-input" required>
            </div>
            <div>
                <label class="sms-label">Start Time</label>
                <input type="time" name="start_time" x-model="formStart" class="sms-input" required>
            </div>
            <div>
                <label class="sms-label">End Time</label>
                <input type="time" name="end_time" x-model="formEnd" class="sms-input" required>
            </div>

            <div x-show="!formBreak">
                <label class="sms-label">Subject</label>
                <select name="subject_id" class="sms-input">
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="!formBreak">
                <label class="sms-label">Teacher</label>
                <select name="teacher_id" class="sms-input">
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sms-label">Room Number</label>
                <input type="text" name="room_number" placeholder="R-801" class="sms-input">
            </div>
            <div class="flex flex-col justify-end gap-2">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="is_break" value="1" x-model="formBreak" class="rounded text-[#0c2340]"> Mark as Break / Recess
                </label>
                <button type="submit" class="sms-btn-primary w-full">Save Period</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
