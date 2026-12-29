@extends('layouts.app')
@section('title', 'Awards & Achievements')
@section('breadcrumb', 'Student Development / Achievements')
@section('content')
<x-page-header title="Awards & Achievements" subtitle="Track academic excellence, sports medals, and cultural awards." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Record Achievement</h2>
        <form action="{{ route('achievements.store') }}" method="POST" class="space-y-3">
            @csrf
            <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
            <input type="text" name="title" placeholder="Award Title" required class="sms-input">
            <select name="category" class="sms-input"><option value="academic">Academic</option><option value="sports">Sports</option><option value="cultural">Cultural</option><option value="attendance">Attendance</option></select>
            <div class="grid grid-cols-2 gap-2"><input type="text" name="award_level" value="School" class="sms-input"><input type="date" name="award_date" value="{{ now()->toDateString() }}" class="sms-input"></div>
            <button class="sms-btn-primary w-full">Save Award</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Award</th><th class="sms-table-th">Category</th><th class="sms-table-th">Date</th></tr></thead>
            <tbody>
                @foreach($achievements as $a)
                <tr>
                    <td class="sms-table-td font-medium">{{ $a->student->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $a->title }} ({{ $a->award_level }})</td>
                    <td class="sms-table-td"><x-badge type="brand">{{ ucfirst($a->category) }}</x-badge></td>
                    <td class="sms-table-td">{{ $a->award_date->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $achievements->links() }}</div>
    </div>
</div>
@endsection
