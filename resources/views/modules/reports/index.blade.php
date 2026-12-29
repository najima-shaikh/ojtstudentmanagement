@extends('layouts.app')
@section('title', 'Reports & Analytics')
@section('breadcrumb', 'Analytics / Reports')
@section('content')
<x-page-header title="Reports & Analytics" subtitle="Academic, financial, attendance, and library reports with PDF/Excel export.">
    <x-slot:actions>
        <a href="{{ route('reports.pdf', ['type' => 'students']) }}" class="sms-btn-secondary">Students PDF</a>
        <a href="{{ route('reports.pdf', ['type' => 'fees']) }}" class="sms-btn-secondary">Financial PDF</a>
        <a href="{{ route('reports.pdf', ['type' => 'toppers']) }}" class="sms-btn-primary">Toppers PDF</a>
    </x-slot:actions>
</x-page-header>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <x-stat-card title="Total Fees Collected" :value="'₹' . number_format($totalCollected, 2)" icon="indian-rupee" color="emerald" />
    <x-stat-card title="Total Pending Fees" :value="'₹' . number_format($totalPending, 2)" icon="alert-circle" color="rose" />
    <x-stat-card title="Overdue Library Books" :value="$overdueBooks->count()" icon="book" color="amber" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Class-Wise Strength</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Class</th><th class="sms-table-th">Students</th></tr></thead>
            <tbody>
                @foreach($classes as $c)
                <tr><td class="sms-table-td font-medium">{{ $c->name }}</td><td class="sms-table-td">{{ $c->students_count }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Top Performers</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Class</th><th class="sms-table-th">Percentage</th></tr></thead>
            <tbody>
                @forelse($toppers as $t)
                <tr><td class="sms-table-td font-medium">{{ $t->student->full_name ?? '' }}</td><td class="sms-table-td">{{ $t->schoolClass->name ?? '' }}</td><td class="sms-table-td font-bold text-emerald-600">{{ $t->percentage }}%</td></tr>
                @empty
                <tr><td colspan="3" class="sms-table-td text-slate-500">No report cards generated yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
