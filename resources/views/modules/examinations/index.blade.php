@extends('layouts.app')
@section('title', 'Examinations & Paper Setting')
@section('breadcrumb', 'Academics / Examinations & Papers')

@section('content')
<x-page-header title="Examinations &amp; Paper Setting" subtitle="Create exams, schedule question papers with time/room/invigilator, and jump directly to Marks &amp; Results." />

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left: Create Examination Form -->
    <div class="sms-card p-5 lg:col-span-4 h-fit">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4 flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-4 h-4 text-amber-500"></i> Create New Examination
        </h2>
        <form action="{{ route('examinations.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="sms-label">Academic Year</label>
                <select name="academic_year_id" class="sms-input">
                    @foreach($academicYears as $ay)<option value="{{ $ay->id }}" {{ $ay->is_current ? 'selected' : '' }}>{{ $ay->name }}</option>@endforeach
                </select>
            </div>
            <div><label class="sms-label">Exam Name *</label><input type="text" name="name" placeholder="Half-Yearly Examination 2026" required class="sms-input"></div>
            <div>
                <label class="sms-label">Exam Type</label>
                <select name="exam_type" class="sms-input">
                    @foreach(['unit_test', 'weekly_test', 'monthly_test', 'terminal', 'half_yearly', 'annual', 'practical', 'oral'] as $et)
                        <option value="{{ $et }}">{{ str_replace('_', ' ', ucfirst($et)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Start Date</label><input type="date" name="start_date" required class="sms-input"></div>
                <div><label class="sms-label">End Date</label><input type="date" name="end_date" required class="sms-input"></div>
            </div>
            <div><label class="sms-label">Instructions</label><textarea name="instructions" rows="2" placeholder="Students must carry ID card..." class="sms-input"></textarea></div>
            <button class="sms-btn-primary w-full">Create Examination</button>
        </form>
    </div>

    <!-- Right: Scheduled Exams & Paper Setting -->
    <div class="space-y-5 lg:col-span-8">
        @forelse($examinations as $ex)
        <div class="sms-card overflow-hidden">
            <div class="px-5 py-4 bg-[#0c2340] text-white flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-base">{{ $ex->name }}</h3>
                    <p class="text-xs text-slate-300 mt-0.5">
                        {{ str_replace('_', ' ', ucfirst($ex->exam_type)) }} · {{ $ex->start_date->format('d M Y') }} – {{ $ex->end_date->format('d M Y') }} · {{ $ex->examSubjects->count() }} Papers Scheduled
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('marks.index', ['examination_id' => $ex->id]) }}" class="px-3 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold">Enter Marks</a>
                    <a href="{{ route('results.index', ['examination_id' => $ex->id]) }}" class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold">Results</a>
                    <form action="{{ route('examinations.publish', $ex) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1.5 rounded-lg border border-white/30 text-xs font-semibold {{ $ex->is_published ? 'bg-emerald-500 border-emerald-500 text-white' : 'text-white hover:bg-white/10' }}">
                            {{ $ex->is_published ? 'Published ✓' : 'Publish' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="p-5 space-y-4">
                <!-- Complete Paper Setting Form -->
                <form action="{{ route('examinations.subjects', $ex) }}" method="POST" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Class</label>
                        <select name="school_class_id" class="sms-input py-1.5 text-xs">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Subject</label>
                        <select name="subject_id" class="sms-input py-1.5 text-xs">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Exam Date</label>
                        <input type="date" name="exam_date" value="{{ $ex->start_date->format('Y-m-d') }}" required class="sms-input py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Room #</label>
                        <input type="text" name="room_number" placeholder="Hall-1" class="sms-input py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Start Time</label>
                        <input type="time" name="start_time" value="10:00" class="sms-input py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">End Time</label>
                        <input type="time" name="end_time" value="12:30" class="sms-input py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Invigilator</label>
                        <select name="invigilator_id" class="sms-input py-1.5 text-xs">
                            <option value="">-- Select Teacher --</option>
                            @foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->full_name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Max</label>
                            <input type="number" name="max_marks" value="100" required class="sms-input py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Pass</label>
                            <input type="number" name="passing_marks" value="35" required class="sms-input py-1.5 text-xs">
                        </div>
                    </div>
                    <div class="col-span-2 sm:col-span-4 flex justify-end pt-1">
                        <button class="sms-btn-primary py-1.5 px-4 text-xs">+ Schedule Paper</button>
                    </div>
                </form>

                <!-- Scheduled Papers Table -->
                @if($ex->examSubjects->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr>
                                <th class="sms-table-th">Class &amp; Subject</th>
                                <th class="sms-table-th">Date &amp; Time</th>
                                <th class="sms-table-th">Room / Invigilator</th>
                                <th class="sms-table-th">Marks</th>
                                <th class="sms-table-th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ex->examSubjects as $es)
                            <tr>
                                <td class="sms-table-td">
                                    <div class="font-bold text-[#0c2340] dark:text-white">{{ $es->subject->name ?? '-' }}</div>
                                    <div class="text-slate-400">{{ $es->schoolClass->name ?? '-' }}</div>
                                </td>
                                <td class="sms-table-td">
                                    <div>{{ $es->exam_date->format('d M Y') }}</div>
                                    <div class="text-slate-400">{{ $es->start_time ? substr($es->start_time, 0, 5) : '10:00' }} – {{ $es->end_time ? substr($es->end_time, 0, 5) : '12:30' }}</div>
                                </td>
                                <td class="sms-table-td">
                                    <div>{{ $es->room_number ?? 'TBA' }}</div>
                                    <div class="text-slate-400">{{ $es->invigilator->full_name ?? 'Unassigned' }}</div>
                                </td>
                                <td class="sms-table-td font-semibold">{{ $es->max_marks }} / {{ $es->passing_marks }}</td>
                                <td class="sms-table-td text-right space-x-2">
                                    <a href="{{ route('marks.index', ['examination_id' => $ex->id, 'exam_subject_id' => $es->id]) }}" class="text-blue-800 dark:text-amber-400 font-bold hover:underline">Marks</a>
                                    <form action="{{ route('examinations.subjects.destroy', $es) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-xs text-slate-400 text-center py-4">No papers scheduled yet. Use the form above to add question papers.</p>
                @endif
            </div>
        </div>
        @empty
        <div class="sms-card p-8 text-center text-sm text-slate-500">No examinations created yet.</div>
        @endforelse
        {{ $examinations->links() }}
    </div>
</div>
@endsection
