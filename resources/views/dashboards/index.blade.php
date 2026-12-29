@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard / Overview')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
@endphp

<!-- Interactive Welcome Hero Banner -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#07192e] via-[#0c2340] to-[#12345e] text-white p-6 sm:p-8 mb-6 shadow-lg">
    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-amber-400/15 blur-2xl pointer-events-none"></div>
    <div class="absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-sky-400/10 blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/35 text-amber-300 text-[11px] font-bold uppercase tracking-wider mb-3">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> {{ auth()->user()->primaryRoleName() }} Workspace
            </span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold">{{ $greeting }}, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-slate-300 mt-1.5">Here is your live school overview for Classes 5th to 10th as of {{ now()->format('l, d M Y') }}.</p>
        </div>

        <div class="flex flex-wrap gap-2.5 shrink-0">
            @if(in_array($role, ['super_admin', 'school_admin', 'principal']))
                <a href="{{ route('students.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Add Student
                </a>
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i> Attendance
                </a>
                <a href="{{ route('fees.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="indian-rupee" class="w-4 h-4"></i> Collect Fee
                </a>
            @elseif($role === 'teacher')
                <a href="{{ route('timetable.index', ['mode' => 'teacher']) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="clock" class="w-4 h-4"></i> My Timetable
                </a>
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i> Mark Attendance
                </a>
                <a href="{{ route('homework.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="book-open-check" class="w-4 h-4"></i> Homework
                </a>
                <a href="{{ route('marks.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Enter Marks
                </a>
            @elseif($role === 'accountant')
                <a href="{{ route('fees.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    <i data-lucide="indian-rupee" class="w-4 h-4"></i> Fees &amp; Payments Ledger
                </a>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold transition">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Financial Reports
                </a>
            @elseif($role === 'librarian')
                <a href="{{ route('library.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    <i data-lucide="library" class="w-4 h-4"></i> Library Catalog &amp; Issues
                </a>
            @elseif($role === 'transport_manager')
                <a href="{{ route('transport.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shadow transition">
                    <i data-lucide="bus" class="w-4 h-4"></i> Vehicles &amp; Routes
                </a>
            @endif
        </div>
    </div>
</div>

<!-- KPI Cards Row 1 -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <x-stat-card title="Total Students" :value="$stats['total_students']" icon="graduation-cap" color="brand" :subtitle="$stats['active_students'] . ' Active · ' . $stats['inactive_students'] . ' Inactive'" />
    <x-stat-card title="Total Teachers" :value="$stats['total_teachers']" icon="user-check" color="sky" :subtitle="$stats['total_classes'] . ' Classes · ' . $stats['total_divisions'] . ' Divisions'" />
    <x-stat-card title="Today's Attendance" :value="$stats['today_present'] . ' Present'" icon="calendar-check" color="emerald" :subtitle="$stats['today_absent'] . ' Absent today'" />
    <x-stat-card title="Fees Collected" :value="'₹' . number_format($stats['fees_collected'], 0)" icon="indian-rupee" color="violet" :subtitle="'₹' . number_format($stats['pending_fees'], 0) . ' Pending'" />
</div>

<!-- KPI Cards Row 2 -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card title="Total Parents" :value="$stats['total_parents']" icon="users" color="amber" />
    <x-stat-card title="Active Subjects" :value="$stats['total_subjects']" icon="book" color="brand" />
    <x-stat-card title="Upcoming Exams" :value="$stats['upcoming_exams']" icon="file-text" color="rose" />
    <x-stat-card title="Pending Requests" :value="$stats['pending_leaves'] + $stats['open_complaints']" icon="inbox" color="amber" :subtitle="$stats['pending_leaves'] . ' Leaves · ' . $stats['open_complaints'] . ' Complaints'" />
</div>

<!-- Interactive Analytics Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="sms-card p-6 lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white flex items-center gap-2"><i data-lucide="bar-chart-3" class="w-4 h-4 text-amber-500"></i> Class-Wise Student Distribution (5th – 10th)</h2>
            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500">Live DB</span>
        </div>
        <div class="h-64"><canvas id="classChart"></canvas></div>
    </div>
    <div class="sms-card p-6">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4 flex items-center gap-2"><i data-lucide="pie-chart" class="w-4 h-4 text-rose-500"></i> Gender Distribution</h2>
        <div class="h-64"><canvas id="genderChart"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="sms-card p-6">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4 flex items-center gap-2"><i data-lucide="trending-up" class="w-4 h-4 text-emerald-500"></i> Monthly Fee Collection ({{ now()->year }})</h2>
        <div class="h-60"><canvas id="feeChart"></canvas></div>
    </div>
    <div class="sms-card p-6">
        <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4 flex items-center gap-2"><i data-lucide="trophy" class="w-4 h-4 text-amber-500"></i> Activities &amp; Sports Overview</h2>
        <div class="h-60"><canvas id="activityChart"></canvas></div>
    </div>
</div>

<!-- Interactive Feeds -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Recent Admissions</h2>
            <a href="{{ route('students.index') }}" class="text-xs font-semibold text-blue-800 dark:text-amber-400 hover:underline">View all →</a>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($recentAdmissions as $s)
                <a href="{{ route('students.show', $s) }}" class="py-3 flex items-center justify-between text-xs hover:bg-slate-50 dark:hover:bg-slate-800/50 -mx-2 px-2 rounded-lg transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-navy-900 text-amber-300 flex items-center justify-center font-bold text-[11px] shrink-0">
                            {{ strtoupper(substr($s->full_name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 dark:text-slate-100 truncate">{{ $s->full_name }}</p>
                            <p class="text-slate-500 truncate">{{ $s->currentClass->name ?? '-' }} {{ $s->currentDivision->name ?? '' }} · {{ $s->admission_number }}</p>
                        </div>
                    </div>
                    <x-badge type="brand">{{ ucfirst($s->status) }}</x-badge>
                </a>
            @empty
                <p class="text-xs text-slate-500 py-4">No students yet.</p>
            @endforelse
        </div>
    </div>

    <div class="sms-card p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Upcoming Events &amp; Exams</h2>
            <a href="{{ route('events.index') }}" class="text-xs font-semibold text-blue-800 dark:text-amber-400 hover:underline">Calendar →</a>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($upcomingExams as $ex)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-bold text-rose-600 dark:text-rose-400">[Exam] {{ $ex->name }}</p>
                        <p class="text-slate-500">{{ $ex->start_date->format('d M Y') }}</p>
                    </div>
                    <x-badge type="danger">{{ str_replace('_', ' ', ucfirst($ex->exam_type)) }}</x-badge>
                </div>
            @endforeach
            @foreach($upcomingEvents as $ev)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <p class="font-bold text-slate-800 dark:text-slate-200">{{ $ev->title }}</p>
                        <p class="text-slate-500">{{ $ev->start_date->format('d M Y') }} · {{ $ev->venue ?? 'Campus' }}</p>
                    </div>
                    <x-badge type="info">{{ ucfirst($ev->event_type) }}</x-badge>
                </div>
            @endforeach
        </div>
    </div>

    <div class="sms-card p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white">Latest Announcements</h2>
            <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-blue-800 dark:text-amber-400 hover:underline">View all →</a>
        </div>
        <div class="space-y-3">
            @forelse($announcements as $ann)
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800 text-xs hover:border-amber-400/60 transition">
                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $ann->title }}</p>
                    <p class="text-slate-500 mt-1 line-clamp-2">{{ $ann->content }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-500 py-4">No announcements posted.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.06)';
    const textColor = isDark ? '#cbd5e1' : '#475569';

    const classLabels = @json($classDistribution->pluck('name'));
    const classCounts = @json($classDistribution->pluck('students_count'));
    new Chart(document.getElementById('classChart'), {
        type: 'bar',
        data: {
            labels: classLabels,
            datasets: [{ label: 'Students', data: classCounts, backgroundColor: '#0c2340', hoverBackgroundColor: '#f5b82e', borderRadius: 8, barPercentage: 0.55 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor } }, x: { grid: { display: false }, ticks: { color: textColor } } }
        }
    });

    const gData = @json($genderDistribution);
    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(gData).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
            datasets: [{ data: Object.values(gData), backgroundColor: ['#0c2340', '#d99b16', '#10b981'], borderWidth: 0, hoverOffset: 8 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { color: textColor } } } }
    });

    const mFees = @json($monthlyFees);
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    new Chart(document.getElementById('feeChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Collected (₹)',
                data: months.map((_, i) => mFees[i + 1] ?? 0),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.14)',
                pointBackgroundColor: '#10b981',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor } }, x: { grid: { display: false }, ticks: { color: textColor } } }
        }
    });

    const actCounts = @json($activityCounts);
    new Chart(document.getElementById('activityChart'), {
        type: 'bar',
        data: {
            labels: ['Curricular', 'Co-Curricular', 'Sports Events'],
            datasets: [{
                label: 'Events',
                data: [actCounts.curricular, actCounts.co_curricular, actCounts.sports],
                backgroundColor: ['#0c2340', '#6366f1', '#f5b82e'],
                borderRadius: 8,
                barPercentage: 0.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor } }, x: { grid: { display: false }, ticks: { color: textColor } } }
        }
    });
});
</script>
@endpush
