@extends('layouts.app')
@section('title', 'My Results')
@section('breadcrumb', 'Student Portal / Results')
@section('content')
<x-page-header title="My Examination Results" subtitle="View scores and download official PDF report cards." />
<div class="sms-card overflow-hidden">
    <table class="w-full text-left">
        <thead><tr><th class="sms-table-th">Examination</th><th class="sms-table-th">Marks</th><th class="sms-table-th">Percentage / Grade</th><th class="sms-table-th">Rank</th><th class="sms-table-th text-right">PDF</th></tr></thead>
        <tbody>
            @forelse($reportCards as $rc)
            <tr>
                <td class="sms-table-td font-semibold">{{ $rc->examination->name ?? '' }}</td>
                <td class="sms-table-td">{{ $rc->total_obtained_marks }} / {{ $rc->total_max_marks }}</td>
                <td class="sms-table-td">{{ $rc->percentage }}% ({{ $rc->grade }})</td>
                <td class="sms-table-td">#{{ $rc->rank ?? '-' }}</td>
                <td class="sms-table-td text-right"><a href="{{ route('results.pdf', $rc) }}" class="sms-btn-secondary text-xs py-1">Download PDF</a></td>
            </tr>
            @empty
            <tr><td colspan="5" class="sms-table-td text-center text-slate-500">No results published yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
