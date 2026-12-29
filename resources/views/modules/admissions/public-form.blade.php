@extends('layouts.guest')
@section('title', 'Online Admission Form')
@section('content')
<div class="max-w-2xl mx-auto p-6 w-full">
    <div class="sms-card p-8">
        <h1 class="text-xl font-bold mb-1">Online Student Admission (Class 5th to 10th)</h1>
        <p class="text-xs text-slate-500 mb-6">{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</p>
        @if(session('success'))<div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-800 text-xs">{{ session('success') }}</div>@endif
        <form action="{{ route('public.admission.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div><label class="sms-label">Academic Year</label><select name="academic_year_id" class="sms-input">@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select></div>
            <div><label class="sms-label">Applying Class</label><select name="applying_class_id" class="sms-input">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="sms-label">Student Full Name *</label><input type="text" name="student_name" required class="sms-input"></div>
            <div><label class="sms-label">Date of Birth *</label><input type="date" name="dob" required class="sms-input"></div>
            <div><label class="sms-label">Gender *</label><select name="gender" class="sms-input"><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
            <div><label class="sms-label">Previous School</label><input type="text" name="previous_school" class="sms-input"></div>
            <div><label class="sms-label">Parent Name *</label><input type="text" name="parent_name" required class="sms-input"></div>
            <div><label class="sms-label">Parent Phone *</label><input type="text" name="parent_phone" required class="sms-input"></div>
            <div class="sm:col-span-2"><label class="sms-label">Address</label><textarea name="address" rows="2" class="sms-input"></textarea></div>
            <div class="sm:col-span-2 flex justify-between items-center pt-2">
                <a href="{{ route('login') }}" class="text-xs text-brand-600 hover:underline">← Back to Login</a>
                <button class="sms-btn-primary">Submit Application</button>
            </div>
        </form>
    </div>
</div>
@endsection
