@extends('layouts.app')
@section('title', $student->full_name)
@section('breadcrumb', 'Students / Profile & History')

@section('content')
<x-page-header :title="$student->full_name" :subtitle="$student->student_uid . ' · ' . $student->admission_number . ' · ' . ($student->currentClass->name ?? '') . ' ' . ($student->currentDivision->name ?? '')">
    <x-slot:actions>
        <a href="{{ route('students.id-card', $student) }}" class="sms-btn-secondary"><i data-lucide="qr-code" class="w-4 h-4"></i> Download ID Card</a>
        <a href="{{ route('students.edit', $student) }}" class="sms-btn-primary"><i data-lucide="edit" class="w-4 h-4"></i> Edit Profile</a>
    </x-slot:actions>
</x-page-header>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Left Summary Card + QR -->
    <div class="sms-card p-6 space-y-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-brand-100 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 flex items-center justify-center font-bold text-xl">
                {{ strtoupper(substr($student->full_name, 0, 2)) }}
            </div>
            <div>
                <h2 class="font-bold text-lg">{{ $student->full_name }}</h2>
                <p class="text-xs text-slate-500">Roll No: {{ $student->roll_number ?? '-' }} · {{ ucfirst($student->gender) }}</p>
                <x-badge :type="$student->status === 'active' ? 'success' : 'warning'" class="mt-1">{{ ucfirst($student->status) }}</x-badge>
            </div>
        </div>
        <div class="text-xs space-y-2 pt-3 border-t border-slate-100 dark:border-slate-800">
            <div class="flex justify-between"><span class="text-slate-500">DOB:</span><span>{{ $student->dob?->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Blood Group:</span><span>{{ $student->blood_group ?? 'N/A' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Attendance:</span><span class="font-bold text-emerald-600">{{ $attendancePercentage }}%</span></div>
            <div class="flex justify-between"><span class="text-slate-500">House:</span><span>{{ $student->houseMemberships->first()?->house->name ?? 'Unassigned' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Emergency:</span><span>{{ $student->emergency_contact ?? 'N/A' }}</span></div>
        </div>
        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-col items-center">
            <div class="w-28 h-28 bg-white p-2 rounded-lg border">{!! $qrSvg !!}</div>
            <p class="text-[11px] text-slate-400 mt-1">Student QR ID</p>
        </div>
    </div>

    <!-- Right History Tabs -->
    <div class="sms-card p-6 lg:col-span-2" x-data="{ tab: 'academics' }">
        <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 mb-4 text-xs font-medium">
            <button @click="tab = 'academics'" :class="tab === 'academics' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800'" class="px-3 py-1.5 rounded-lg">5th–10th History & Results</button>
            <button @click="tab = 'fees'" :class="tab === 'fees' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800'" class="px-3 py-1.5 rounded-lg">Fees & Payments</button>
            <button @click="tab = 'activities'" :class="tab === 'activities' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800'" class="px-3 py-1.5 rounded-lg">Activities, Sports & Awards</button>
            <button @click="tab = 'behaviour'" :class="tab === 'behaviour' ? 'bg-brand-600 text-white' : 'bg-slate-100 dark:bg-slate-800'" class="px-3 py-1.5 rounded-lg">Behaviour & Documents</button>
        </div>

        <div x-show="tab === 'academics'" class="space-y-4">
            <h3 class="text-xs font-semibold uppercase text-slate-400">Enrollment History (Class 5th to 10th)</h3>
            <table class="w-full text-left text-xs">
                <thead><tr><th class="sms-table-th">Year</th><th class="sms-table-th">Class</th><th class="sms-table-th">Roll</th><th class="sms-table-th">Status</th></tr></thead>
                <tbody>
                    @foreach($student->enrollments as $en)
                    <tr>
                        <td class="sms-table-td">{{ $en->academicYear->name ?? '-' }}</td>
                        <td class="sms-table-td">{{ $en->schoolClass->name ?? '-' }} {{ $en->division->name ?? '' }}</td>
                        <td class="sms-table-td">{{ $en->roll_number }}</td>
                        <td class="sms-table-td"><x-badge type="brand">{{ ucfirst($en->status) }}</x-badge></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3 class="text-xs font-semibold uppercase text-slate-400 pt-3">Examination Report Cards</h3>
            <table class="w-full text-left text-xs">
                <thead><tr><th class="sms-table-th">Exam</th><th class="sms-table-th">Marks</th><th class="sms-table-th">% / Grade</th><th class="sms-table-th">Rank</th><th class="sms-table-th">PDF</th></tr></thead>
                <tbody>
                    @forelse($student->reportCards as $rc)
                    <tr>
                        <td class="sms-table-td font-medium">{{ $rc->examination->name ?? '-' }}</td>
                        <td class="sms-table-td">{{ $rc->total_obtained_marks }} / {{ $rc->total_max_marks }}</td>
                        <td class="sms-table-td">{{ $rc->percentage }}% ({{ $rc->grade }})</td>
                        <td class="sms-table-td">#{{ $rc->rank ?? '-' }}</td>
                        <td class="sms-table-td"><a href="{{ route('results.pdf', $rc) }}" class="text-brand-600 hover:underline">Download</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="sms-table-td text-slate-500">No report cards generated yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="tab === 'fees'" x-cloak class="space-y-3">
            <table class="w-full text-left text-xs">
                <thead><tr><th class="sms-table-th">Fee</th><th class="sms-table-th">Total</th><th class="sms-table-th">Paid</th><th class="sms-table-th">Status</th></tr></thead>
                <tbody>
                    @forelse($student->fees as $f)
                    <tr>
                        <td class="sms-table-td">{{ $f->feeStructure->title ?? 'Fee' }}</td>
                        <td class="sms-table-td">₹{{ number_format($f->total_amount, 2) }}</td>
                        <td class="sms-table-td">₹{{ number_format($f->paid_amount, 2) }}</td>
                        <td class="sms-table-td"><x-badge :type="$f->status === 'paid' ? 'success' : 'warning'">{{ ucfirst($f->status) }}</x-badge></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="sms-table-td text-slate-500">No fee records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="tab === 'activities'" x-cloak class="space-y-4 text-xs">
            <div>
                <h4 class="font-semibold mb-2">Achievements & Awards ({{ $student->achievements->count() }})</h4>
                @foreach($student->achievements as $ach)
                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800 mb-2">
                        <strong>{{ $ach->title }}</strong> — {{ ucfirst($ach->category) }} ({{ $ach->award_level }}) · {{ $ach->award_date->format('d M Y') }}
                    </div>
                @endforeach
            </div>
            <div>
                <h4 class="font-semibold mb-2">Sports & Activities</h4>
                @foreach($student->activityParticipations as $ap)
                    <div class="p-2 rounded border border-slate-100 dark:border-slate-800 mb-1">{{ $ap->activity->title ?? '' }} — Position: {{ $ap->position ?? 'Participant' }}</div>
                @endforeach
                @foreach($student->sportsParticipations as $sp)
                    <div class="p-2 rounded border border-slate-100 dark:border-slate-800 mb-1">{{ $sp->sportsEvent->title ?? '' }} — Position: {{ $sp->position ?? 'Participant' }}</div>
                @endforeach
            </div>
        </div>

        <div x-show="tab === 'behaviour'" x-cloak class="space-y-4 text-xs">
            <div>
                <h4 class="font-semibold mb-2">Behaviour & Discipline Records</h4>
                @forelse($student->behaviourRecords as $br)
                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800 mb-2">
                        <x-badge :type="$br->record_type === 'positive' ? 'success' : 'warning'">{{ ucfirst($br->record_type) }}</x-badge>
                        <strong class="ml-2">{{ $br->title }}</strong> ({{ $br->incident_date->format('d M Y') }})
                        <p class="text-slate-500 mt-1">{{ $br->description }}</p>
                    </div>
                @empty
                    <p class="text-slate-500">No behaviour records.</p>
                @endforelse
            </div>

            <form action="{{ route('students.documents', $student) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-slate-200 dark:border-slate-800 flex flex-wrap gap-2">
                @csrf
                <input type="text" name="title" placeholder="Document Title" required class="sms-input w-40">
                <input type="text" name="document_type" placeholder="Type (TC, Birth Cert)" required class="sms-input w-40">
                <input type="file" name="file" required class="text-xs">
                <button class="sms-btn-primary text-xs">Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection
