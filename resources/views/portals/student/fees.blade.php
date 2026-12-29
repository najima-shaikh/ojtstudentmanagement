@extends('layouts.app')
@section('title', 'Fee Status')
@section('breadcrumb', 'Student Portal / Fees')
@section('content')
<x-page-header title="Fee Status & Receipts" subtitle="Track fee dues and download payment receipts." />
<div class="sms-card overflow-hidden">
    <table class="w-full text-left">
        <thead><tr><th class="sms-table-th">Fee</th><th class="sms-table-th">Total</th><th class="sms-table-th">Paid</th><th class="sms-table-th">Balance</th><th class="sms-table-th">Status</th><th class="sms-table-th">Receipts</th></tr></thead>
        <tbody>
            @forelse($fees as $f)
            <tr>
                <td class="sms-table-td font-medium">{{ $f->feeStructure->title ?? 'Fee' }}</td>
                <td class="sms-table-td">₹{{ number_format($f->total_amount, 2) }}</td>
                <td class="sms-table-td">₹{{ number_format($f->paid_amount, 2) }}</td>
                <td class="sms-table-td font-bold">₹{{ number_format($f->balance, 2) }}</td>
                <td class="sms-table-td"><x-badge :type="$f->status === 'paid' ? 'success' : 'warning'">{{ ucfirst($f->status) }}</x-badge></td>
                <td class="sms-table-td text-xs">
                    @foreach($f->payments as $p)
                        <a href="{{ route('fees.receipt', $p) }}" class="text-brand-600 hover:underline block">{{ $p->receipt_number }}</a>
                    @endforeach
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="sms-table-td text-center text-slate-500">No fee records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
