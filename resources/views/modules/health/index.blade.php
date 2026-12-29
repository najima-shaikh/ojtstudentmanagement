@extends('layouts.app')
@section('title', 'Health Records')
@section('breadcrumb', 'Student Development / Health Records')
@section('content')
<x-page-header title="Student Health Records" subtitle="Restricted medical info, allergies, blood groups, and emergency contacts." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Update Health Record</h2>
        <form action="{{ route('health.store') }}" method="POST" class="space-y-3">
            @csrf
            <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
            <div class="grid grid-cols-3 gap-2">
                <input type="text" name="blood_group" placeholder="Blood (O+)" class="sms-input">
                <input type="number" step="0.1" name="height_cm" placeholder="Ht (cm)" class="sms-input">
                <input type="number" step="0.1" name="weight_kg" placeholder="Wt (kg)" class="sms-input">
            </div>
            <input type="text" name="allergies" placeholder="Allergies (if any)" class="sms-input">
            <input type="text" name="emergency_contact" placeholder="Emergency Contact" class="sms-input">
            <textarea name="doctor_notes" rows="2" placeholder="Medical Notes" class="sms-input"></textarea>
            <button class="sms-btn-primary w-full">Save Health Record</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Blood</th><th class="sms-table-th">Allergies</th><th class="sms-table-th">Emergency</th></tr></thead>
            <tbody>
                @foreach($records as $hr)
                <tr>
                    <td class="sms-table-td font-medium">{{ $hr->student->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $hr->blood_group ?? '-' }}</td>
                    <td class="sms-table-td">{{ $hr->allergies ?? 'None' }}</td>
                    <td class="sms-table-td">{{ $hr->emergency_contact ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection
