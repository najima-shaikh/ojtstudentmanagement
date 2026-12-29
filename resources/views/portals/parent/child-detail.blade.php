@extends('layouts.app')
@section('title', $student->full_name)
@section('breadcrumb', 'Parent Portal / Child Progress')
@section('content')
<x-page-header :title="$student->full_name" :subtitle="($student->currentClass->name ?? '') . ' ' . ($student->currentDivision->name ?? '') . ' · Roll ' . $student->roll_number" />
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Report Cards</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Exam</th><th class="sms-table-th">% / Grade</th><th class="sms-table-th">PDF</th></tr></thead>
            <tbody>
                @forelse($student->reportCards as $rc)
                <tr>
                    <td class="sms-table-td">{{ $rc->examination->name ?? '' }}</td>
                    <td class="sms-table-td">{{ $rc->percentage }}% ({{ $rc->grade }})</td>
                    <td class="sms-table-td"><a href="{{ route('results.pdf', $rc) }}" class="text-brand-600 hover:underline">Download</a></td>
                </tr>
                @empty
                <tr><td colspan="3" class="sms-table-td text-slate-500">No report cards yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Fee Status & Receipts</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Fee</th><th class="sms-table-th">Balance</th><th class="sms-table-th">Status</th></tr></thead>
            <tbody>
                @forelse($student->fees as $f)
                <tr>
                    <td class="sms-table-td">{{ $f->feeStructure->title ?? '' }}</td>
                    <td class="sms-table-td">₹{{ number_format($f->balance, 2) }}</td>
                    <td class="sms-table-td"><x-badge :type="$f->status === 'paid' ? 'success' : 'warning'">{{ ucfirst($f->status) }}</x-badge></td>
                </tr>
                @empty
                <tr><td colspan="3" class="sms-table-td text-slate-500">No fees assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
