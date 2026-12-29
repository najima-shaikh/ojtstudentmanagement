@extends('layouts.app')
@section('title', 'System Settings')
@section('breadcrumb', 'Administration / System Settings')

@section('content')
<x-page-header title="System Settings" subtitle="Configure school identity, attendance rules, and grading system." />

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="sms-card p-6">
        <h2 class="text-sm font-semibold mb-4">School Configuration</h2>
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="sms-label">School Name</label><input type="text" name="school_name" value="{{ $settings['school_name'] ?? 'Chandneshwar Vidyalaya, Chandanapuri Sangamner' }}" class="sms-input"></div>
                <div><label class="sms-label">School Code</label><input type="text" name="school_code" value="{{ $settings['school_code'] ?? 'EPHS-001' }}" class="sms-input"></div>
                <div><label class="sms-label">Phone</label><input type="text" name="school_phone" value="{{ $settings['school_phone'] ?? '' }}" class="sms-input"></div>
                <div><label class="sms-label">Email</label><input type="email" name="school_email" value="{{ $settings['school_email'] ?? 'info@chandneshwar.edu' }}" class="sms-input"></div>
                <div><label class="sms-label">Principal Name</label><input type="text" name="principal_name" value="{{ $settings['principal_name'] ?? 'Ashok Changdev Khemnar' }}" class="sms-input"></div>
                <div><label class="sms-label">Min Attendance %</label><input type="number" name="min_attendance_percentage" value="{{ $settings['min_attendance_percentage'] ?? 75 }}" class="sms-input"></div>
                <div class="sm:col-span-2"><label class="sms-label">Address</label><textarea name="school_address" rows="2" class="sms-input">{{ $settings['school_address'] ?? 'Chandanapuri, Maharashtra' }}</textarea></div>
                <div class="sm:col-span-2"><label class="sms-label">School Logo</label><input type="file" name="school_logo" accept="image/*" class="sms-input"></div>
            </div>
            <button type="submit" class="sms-btn-primary">Save Settings</button>
        </form>
    </div>

    <div class="sms-card p-6">
        <h2 class="text-sm font-semibold mb-4">Grading System Rules</h2>
        <form action="{{ route('admin.settings.grading.store') }}" method="POST" class="grid grid-cols-5 gap-2 mb-4">
            @csrf
            <input type="text" name="grade" placeholder="A+" required class="sms-input">
            <input type="number" step="0.01" name="min_percentage" placeholder="Min %" required class="sms-input">
            <input type="number" step="0.01" name="max_percentage" placeholder="Max %" required class="sms-input">
            <input type="number" step="0.1" name="grade_point" placeholder="GP" required class="sms-input">
            <button class="sms-btn-primary">Add</button>
        </form>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Grade</th>
                    <th class="sms-table-th">Range (%)</th>
                    <th class="sms-table-th">GP</th>
                    <th class="sms-table-th text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gradingRules as $rule)
                <tr>
                    <td class="sms-table-td font-bold">{{ $rule->grade }}</td>
                    <td class="sms-table-td">{{ $rule->min_percentage }}% – {{ $rule->max_percentage }}%</td>
                    <td class="sms-table-td">{{ $rule->grade_point }}</td>
                    <td class="sms-table-td text-right">
                        <form action="{{ route('admin.settings.grading.destroy', $rule) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline">Remove</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
