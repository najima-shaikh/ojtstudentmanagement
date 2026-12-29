@extends('layouts.app')
@section('title', 'Academic Years')
@section('breadcrumb', 'Academics / Academic Years')

@section('content')
<x-page-header title="Academic Years" subtitle="Manage school academic sessions." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Add Academic Year</h2>
        <form action="{{ route('academics.years.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Session Name</label><input type="text" name="name" placeholder="2026-2027" required class="sms-input"></div>
            <div><label class="sms-label">Start Date</label><input type="date" name="start_date" required class="sms-input"></div>
            <div><label class="sms-label">End Date</label><input type="date" name="end_date" required class="sms-input"></div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_current" value="1" class="rounded text-brand-600"> Set as Current Session</label>
            <button class="sms-btn-primary w-full">Create Session</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Session</th>
                    <th class="sms-table-th">Duration</th>
                    <th class="sms-table-th">Status</th>
                    <th class="sms-table-th text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($years as $y)
                <tr>
                    <td class="sms-table-td font-semibold">{{ $y->name }}</td>
                    <td class="sms-table-td text-xs">{{ $y->start_date->format('d M Y') }} – {{ $y->end_date->format('d M Y') }}</td>
                    <td class="sms-table-td">
                        <x-badge :type="$y->is_current ? 'success' : 'slate'">{{ $y->is_current ? 'Current' : 'Archived' }}</x-badge>
                    </td>
                    <td class="sms-table-td text-right">
                        @if(!$y->is_current)
                        <form action="{{ route('academics.years.current', $y) }}" method="POST">
                            @csrf
                            <button class="sms-btn-secondary text-xs py-1">Set Current</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
