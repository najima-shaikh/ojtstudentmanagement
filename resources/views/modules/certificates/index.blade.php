@extends('layouts.app')
@section('title', 'Certificates')
@section('breadcrumb', 'Operations / Certificates')

@section('content')
<x-page-header title="Certificates & Document Management" subtitle="Generate Bonafide, Transfer, Character, Study, and Fee Certificates with QR verification." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Request / Generate Certificate</h2>
        <form action="{{ route('certificates.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Student</label><select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->student_uid }})</option>@endforeach</select></div>
            <div>
                <label class="sms-label">Certificate Type</label>
                <select name="certificate_type" class="sms-input">
                    @foreach(['bonafide', 'leaving', 'transfer', 'character', 'study', 'fee'] as $ct)<option value="{{ $ct }}">{{ ucfirst($ct) }} Certificate</option>@endforeach
                </select>
            </div>
            <div><label class="sms-label">Purpose</label><input type="text" name="purpose" placeholder="Scholarship / Bank / Transfer" class="sms-input"></div>
            <button class="sms-btn-primary w-full">Submit</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Cert No</th><th class="sms-table-th">Student</th><th class="sms-table-th">Type</th><th class="sms-table-th">Status</th><th class="sms-table-th text-right">PDF</th></tr></thead>
            <tbody>
                @foreach($certificates as $cert)
                <tr>
                    <td class="sms-table-td font-mono">{{ $cert->certificate_number }}</td>
                    <td class="sms-table-td font-medium">{{ $cert->student->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ ucfirst($cert->certificate_type) }}</td>
                    <td class="sms-table-td"><x-badge :type="$cert->status === 'issued' ? 'success' : 'warning'">{{ ucfirst($cert->status) }}</x-badge></td>
                    <td class="sms-table-td text-right space-x-2">
                        @if($cert->status === 'pending' && auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'principal']))
                            <form action="{{ route('certificates.issue', $cert) }}" method="POST" class="inline">@csrf<button class="text-emerald-600 hover:underline">Issue</button></form>
                        @endif
                        @if($cert->status === 'issued')
                            <a href="{{ route('certificates.pdf', $cert) }}" class="text-brand-600 hover:underline">Download PDF</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $certificates->links() }}</div>
    </div>
</div>
@endsection
