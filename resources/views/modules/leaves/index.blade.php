@extends('layouts.app')
@section('title', 'Leave Management')
@section('breadcrumb', 'Operations / Leave Management')
@section('content')
<x-page-header title="Leave Management" subtitle="Submit and review student & teacher leave requests." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @if(auth()->user()->student || auth()->user()->teacher)
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Apply for Leave</h2>
        <form action="{{ route('leaves.store') }}" method="POST" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">From</label><input type="date" name="start_date" required class="sms-input"></div>
                <div><label class="sms-label">To</label><input type="date" name="end_date" required class="sms-input"></div>
            </div>
            <div><label class="sms-label">Category</label><select name="leave_category" class="sms-input"><option value="sick">Sick Leave</option><option value="casual">Casual Leave</option><option value="family">Family Function</option></select></div>
            <div><label class="sms-label">Reason</label><textarea name="reason" rows="3" required class="sms-input"></textarea></div>
            <button class="sms-btn-primary w-full">Submit Request</button>
        </form>
    </div>
    @endif
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Applicant</th><th class="sms-table-th">Dates</th><th class="sms-table-th">Reason</th><th class="sms-table-th">Status</th><th class="sms-table-th text-right">Action</th></tr></thead>
            <tbody>
                @foreach($leaves as $lv)
                <tr>
                    <td class="sms-table-td font-medium">{{ $lv->applicant_type === 'student' ? ($lv->student->full_name ?? '') : ($lv->teacher->full_name ?? '') }} <span class="text-slate-400">({{ ucfirst($lv->applicant_type) }})</span></td>
                    <td class="sms-table-td">{{ $lv->start_date->format('d M') }} – {{ $lv->end_date->format('d M Y') }}</td>
                    <td class="sms-table-td">{{ $lv->reason }}</td>
                    <td class="sms-table-td"><x-badge :type="$lv->status === 'approved' ? 'success' : ($lv->status === 'rejected' ? 'danger' : 'warning')">{{ ucfirst($lv->status) }}</x-badge></td>
                    <td class="sms-table-td text-right space-x-1">
                        @if($lv->status === 'pending' && auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'principal', 'teacher']))
                            <form action="{{ route('leaves.review', $lv) }}" method="POST" class="inline">@csrf<input type="hidden" name="status" value="approved"><button class="text-emerald-600 hover:underline">Approve</button></form>
                            <form action="{{ route('leaves.review', $lv) }}" method="POST" class="inline">@csrf<input type="hidden" name="status" value="rejected"><button class="text-rose-600 hover:underline">Reject</button></form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $leaves->links() }}</div>
    </div>
</div>
@endsection
