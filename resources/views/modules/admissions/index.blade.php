@extends('layouts.app')
@section('title', 'Admissions')
@section('breadcrumb', 'Operations / Admissions')

@section('content')
<x-page-header title="Admission Management" subtitle="Review online admission applications and enroll approved students.">
    <x-slot:actions>
        <a href="{{ route('public.admission') }}" target="_blank" class="sms-btn-secondary">Open Public Admission Form ↗</a>
    </x-slot:actions>
</x-page-header>

<div class="sms-card overflow-hidden">
    <table class="w-full text-left">
        <thead><tr><th class="sms-table-th">App No</th><th class="sms-table-th">Student</th><th class="sms-table-th">Applying Class</th><th class="sms-table-th">Parent</th><th class="sms-table-th">Status</th><th class="sms-table-th text-right">Action</th></tr></thead>
        <tbody>
            @forelse($admissions as $adm)
            <tr>
                <td class="sms-table-td font-mono text-xs">{{ $adm->application_number }}</td>
                <td class="sms-table-td font-medium">{{ $adm->student_name }} <div class="text-xs text-slate-400">{{ ucfirst($adm->gender) }} · {{ $adm->dob->format('d M Y') }}</div></td>
                <td class="sms-table-td">{{ $adm->applyingClass->name ?? '' }}</td>
                <td class="sms-table-td text-xs">{{ $adm->parent_name }} ({{ $adm->parent_phone }})</td>
                <td class="sms-table-td"><x-badge :type="$adm->status === 'enrolled' ? 'success' : ($adm->status === 'rejected' ? 'danger' : 'warning')">{{ ucfirst($adm->status) }}</x-badge></td>
                <td class="sms-table-td text-right space-x-1">
                    @if($adm->status === 'pending')
                    <form action="{{ route('admissions.review', $adm) }}" method="POST" class="inline">@csrf<input type="hidden" name="status" value="approved"><button class="sms-btn-primary text-xs py-1">Approve & Enroll</button></form>
                    <form action="{{ route('admissions.review', $adm) }}" method="POST" class="inline">@csrf<input type="hidden" name="status" value="rejected"><button class="sms-btn-danger text-xs py-1">Reject</button></form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="sms-table-td text-center text-slate-500">No admission applications yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $admissions->links() }}</div>
</div>
@endsection
