@extends('layouts.app')
@section('title', 'Security & Audit Logs')
@section('breadcrumb', 'Administration / Audit Logs')

@section('content')
<x-page-header title="Security & Audit Logs" subtitle="Immutable trail of critical system actions." />
<div class="sms-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Timestamp</th>
                    <th class="sms-table-th">User</th>
                    <th class="sms-table-th">Action</th>
                    <th class="sms-table-th">Target</th>
                    <th class="sms-table-th">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="sms-table-td text-xs">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                    <td class="sms-table-td">{{ $log->user->name ?? 'System' }}</td>
                    <td class="sms-table-td"><x-badge type="brand">{{ $log->action }}</x-badge></td>
                    <td class="sms-table-td text-xs font-mono">{{ $log->model_type ? class_basename($log->model_type) . '#' . $log->model_id : '-' }}</td>
                    <td class="sms-table-td text-xs font-mono">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="sms-table-td text-center text-slate-500">No audit logs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $logs->links() }}</div>
</div>
@endsection
