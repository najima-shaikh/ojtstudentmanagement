@extends('layouts.guest')
@section('title', 'Certificate Verification')
@section('content')
<div class="max-w-md mx-auto p-6">
    <div class="sms-card p-6 text-center">
        @if($certificate)
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3"><i data-lucide="check-circle" class="w-6 h-6"></i></div>
            <h1 class="text-lg font-bold text-emerald-700">Verified Official Certificate</h1>
            <p class="text-xs text-slate-500 mt-2">Certificate No: <strong>{{ $certificate->certificate_number }}</strong></p>
            <p class="text-xs text-slate-500">Student: <strong>{{ $certificate->student->full_name }}</strong> ({{ $certificate->student->currentClass->name ?? '' }})</p>
            <p class="text-xs text-slate-500">Type: {{ ucfirst($certificate->certificate_type) }} · Issued: {{ $certificate->issued_date?->format('d M Y') }}</p>
        @else
            <h1 class="text-lg font-bold text-rose-600">Invalid Certificate Hash</h1>
            <p class="text-xs text-slate-500 mt-2">No matching certificate found in school records.</p>
        @endif
    </div>
</div>
@endsection
