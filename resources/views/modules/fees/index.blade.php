@extends('layouts.app')
@section('title', 'Fees & Accounts')
@section('breadcrumb', 'Finance / Accountant & Fees Ledger')

@section('content')
<x-page-header title="Accountant — Fees &amp; Payments Ledger" subtitle="Track every student's total fees, paid amount, pending balance, discounts, and PDF receipts.">
    <x-slot:actions>
        <a href="{{ route('reports.pdf', ['type' => 'fees']) }}" class="sms-btn-secondary">
            <i data-lucide="download" class="w-4 h-4"></i> Financial PDF
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Accountant Summary KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-stat-card title="Total Expected Fees" :value="'₹' . number_format($summary['expected'], 0)" icon="wallet" color="brand" />
    <x-stat-card title="Total Collected (Paid)" :value="'₹' . number_format($summary['collected'], 0)" icon="check-circle-2" color="emerald" :subtitle="$summary['paid_count'] . ' fully paid records'" />
    <x-stat-card title="Total Pending Balance" :value="'₹' . number_format($summary['pending'], 0)" icon="alert-circle" color="rose" :subtitle="$summary['pending_count'] . ' pending / partial'" />
    <x-stat-card title="Collection Rate" :value="($summary['expected'] > 0 ? round(($summary['collected'] / $summary['expected']) * 100, 1) : 0) . '%'" icon="trending-up" color="amber" />
</div>

<!-- Tabbed Workspace: Per-Student Ledger | Create/Assign Fees | Receipts History -->
<div x-data="{ tab: 'ledger' }" class="space-y-6">
    <div class="flex flex-wrap gap-2">
        <button @click="tab = 'ledger'" :class="tab === 'ledger' ? 'bg-[#0c2340] text-amber-300 shadow' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300'" class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
            Per-Student Fee Ledger ({{ $studentFees->total() }})
        </button>
        <button @click="tab = 'assign'" :class="tab === 'assign' ? 'bg-[#0c2340] text-amber-300 shadow' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300'" class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
            Create &amp; Assign Fees
        </button>
        <button @click="tab = 'receipts'" :class="tab === 'receipts' ? 'bg-[#0c2340] text-amber-300 shadow' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300'" class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
            Payment Receipts ({{ $recentPayments->count() }})
        </button>
    </div>

    <!-- TAB 1: PER-STUDENT FEE LEDGER -->
    <div x-show="tab === 'ledger'" class="sms-card overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student name / UID..." class="sms-input w-56 py-2 text-xs">
                <select name="class_id" class="sms-input w-36 py-2 text-xs">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="sms-input w-36 py-2 text-xs">
                    <option value="">All Status</option>
                    @foreach(['pending', 'partial', 'paid', 'overdue'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button class="sms-btn-secondary py-2 text-xs">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr>
                        <th class="sms-table-th">Student</th>
                        <th class="sms-table-th">Fee Head</th>
                        <th class="sms-table-th text-right">Total</th>
                        <th class="sms-table-th text-right">Paid</th>
                        <th class="sms-table-th text-right">Pending</th>
                        <th class="sms-table-th">Status</th>
                        <th class="sms-table-th">Collect Payment / Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studentFees as $sf)
                    <tr>
                        <td class="sms-table-td text-xs">
                            <a href="{{ route('students.show', $sf->student) }}" class="font-bold text-[#0c2340] dark:text-amber-300 hover:underline">{{ $sf->student->full_name }}</a>
                            <div class="text-slate-500">{{ $sf->student->currentClass->name ?? '' }} {{ $sf->student->currentDivision->name ?? '' }} · {{ $sf->student->student_uid }}</div>
                        </td>
                        <td class="sms-table-td text-xs">
                            <div class="font-semibold">{{ $sf->feeStructure->title ?? 'School Fee' }}</div>
                            <div class="text-slate-400 capitalize">{{ $sf->feeStructure->fee_type ?? '' }} @if($sf->due_date) · Due {{ $sf->due_date->format('d M Y') }} @endif</div>
                        </td>
                        <td class="sms-table-td text-right text-xs font-semibold">
                            ₹{{ number_format($sf->total_amount, 0) }}
                            @if($sf->discount_amount > 0)
                                <div class="text-[10px] text-emerald-600">-₹{{ number_format($sf->discount_amount, 0) }} disc</div>
                            @endif
                            @if($sf->fine_amount > 0)
                                <div class="text-[10px] text-rose-600">+₹{{ number_format($sf->fine_amount, 0) }} fine</div>
                            @endif
                        </td>
                        <td class="sms-table-td text-right text-xs font-bold text-emerald-600">
                            ₹{{ number_format($sf->paid_amount, 0) }}
                        </td>
                        <td class="sms-table-td text-right text-xs font-bold {{ $sf->balance > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                            ₹{{ number_format($sf->balance, 0) }}
                        </td>
                        <td class="sms-table-td">
                            <x-badge :type="$sf->status === 'paid' ? 'success' : ($sf->status === 'partial' ? 'info' : ($sf->status === 'overdue' ? 'danger' : 'warning'))">
                                {{ ucfirst($sf->status) }}
                            </x-badge>
                        </td>
                        <td class="sms-table-td">
                            @if($sf->balance > 0)
                                <form action="{{ route('fees.collect', $sf) }}" method="POST" class="flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    <input type="number" step="1" name="amount" value="{{ $sf->balance }}" min="1" max="{{ $sf->balance }}" class="sms-input w-24 py-1 text-xs" required>
                                    <select name="payment_method" class="sms-input w-24 py-1 text-xs">
                                        <option value="cash">Cash</option>
                                        <option value="upi">UPI</option>
                                        <option value="bank_transfer">Bank</option>
                                        <option value="online">Online</option>
                                    </select>
                                    <button class="sms-btn-primary py-1 px-2.5 text-xs">Collect</button>
                                </form>
                            @else
                                @if($sf->payments->isNotEmpty())
                                    <a href="{{ route('fees.receipt', $sf->payments->last()) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:underline">
                                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i> Receipt PDF
                                    </a>
                                @else
                                    <span class="text-xs text-emerald-600 font-semibold">Paid in Full</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="sms-table-td text-center py-8 text-slate-500">No student fee records match your filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">{{ $studentFees->links() }}</div>
    </div>

    <!-- TAB 2: CREATE & ASSIGN FEES -->
    <div x-show="tab === 'assign'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="sms-card p-6">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4">Create Class Fee Structure</h2>
            <form action="{{ route('fees.structures.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="sms-label">Academic Year</label>
                        <select name="academic_year_id" class="sms-input">@foreach($academicYears as $ay)<option value="{{ $ay->id }}" {{ $ay->is_current ? 'selected' : '' }}>{{ $ay->name }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="sms-label">Class</label>
                        <select name="school_class_id" class="sms-input">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="sms-label">Fee Type</label>
                        <select name="fee_type" class="sms-input">@foreach(['tuition', 'admission', 'examination', 'library', 'transport', 'other'] as $ft)<option value="{{ $ft }}">{{ ucfirst($ft) }}</option>@endforeach</select>
                    </div>
                    <div>
                        <label class="sms-label">Amount (₹)</label>
                        <input type="number" name="amount" required class="sms-input" placeholder="15000">
                    </div>
                </div>
                <div><label class="sms-label">Title</label><input type="text" name="title" placeholder="Term 2 Tuition Fee" required class="sms-input"></div>
                <div><label class="sms-label">Due Date</label><input type="date" name="due_date" class="sms-input"></div>
                <label class="inline-flex items-center gap-2 text-xs font-semibold"><input type="checkbox" name="assign_to_class" value="1" checked class="rounded text-[#0c2340]"> Assign automatically to all active students in this class</label>
                <button class="sms-btn-primary w-full">Create &amp; Assign Class Fee</button>
            </form>
        </div>

        <div class="sms-card p-6">
            <h2 class="text-sm font-bold text-[#0c2340] dark:text-white mb-4">Assign Fee to Individual Student</h2>
            <form action="{{ route('fees.assign-student') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="sms-label">Select Student</label>
                    <select name="student_id" required class="sms-input">
                        @foreach($allStudents as $st)
                            <option value="{{ $st->id }}">{{ $st->full_name }} ({{ $st->currentClass->name ?? '' }} · {{ $st->student_uid }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sms-label">Select Fee Structure</label>
                    <select name="fee_structure_id" required class="sms-input">
                        @foreach($structures as $str)
                            <option value="{{ $str->id }}">{{ $str->title }} — ₹{{ number_format($str->amount, 0) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sms-label">Scholarship / Discount (₹, optional)</label>
                    <input type="number" name="discount_amount" value="0" min="0" class="sms-input">
                </div>
                <button class="sms-btn-primary w-full">Assign Fee to Student</button>
            </form>
        </div>
    </div>

    <!-- TAB 3: RECENT PAYMENT RECEIPTS -->
    <div x-show="tab === 'receipts'" x-cloak class="sms-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="sms-table-th">Receipt No</th>
                        <th class="sms-table-th">Student</th>
                        <th class="sms-table-th">Fee Head</th>
                        <th class="sms-table-th text-right">Amount Paid</th>
                        <th class="sms-table-th">Method</th>
                        <th class="sms-table-th">Date</th>
                        <th class="sms-table-th text-right">PDF</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td class="sms-table-td font-mono text-xs font-semibold">{{ $p->receipt_number }}</td>
                        <td class="sms-table-td text-xs font-bold">{{ $p->student->full_name ?? '-' }}</td>
                        <td class="sms-table-td text-xs">{{ $p->studentFee->feeStructure->title ?? '-' }}</td>
                        <td class="sms-table-td text-right text-xs font-bold text-emerald-600">₹{{ number_format($p->amount, 2) }}</td>
                        <td class="sms-table-td text-xs uppercase">{{ $p->payment_method }}</td>
                        <td class="sms-table-td text-xs">{{ $p->payment_date->format('d M Y') }}</td>
                        <td class="sms-table-td text-right">
                            <a href="{{ route('fees.receipt', $p) }}" class="sms-btn-secondary py-1 text-xs">Download PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="sms-table-td text-center py-6 text-slate-500">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
