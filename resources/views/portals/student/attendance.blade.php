@extends('layouts.app')
@section('title', 'My Attendance')
@section('breadcrumb', 'Student Portal / Attendance')
@section('content')
<x-page-header title="My Attendance History" :subtitle="$student->full_name" />
<div class="sms-card overflow-hidden">
    <table class="w-full text-left">
        <thead><tr><th class="sms-table-th">Date</th><th class="sms-table-th">Status</th><th class="sms-table-th">Method</th></tr></thead>
        <tbody>
            @forelse($attendances as $a)
            <tr>
                <td class="sms-table-td">{{ $a->date->format('d M Y (D)') }}</td>
                <td class="sms-table-td"><x-badge :type="$a->status === 'present' ? 'success' : ($a->status === 'absent' ? 'danger' : 'warning')">{{ ucfirst($a->status) }}</x-badge></td>
                <td class="sms-table-td text-xs uppercase">{{ $a->method }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="sms-table-td text-center text-slate-500">No attendance records.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $attendances->links() }}</div>
</div>
@endsection
