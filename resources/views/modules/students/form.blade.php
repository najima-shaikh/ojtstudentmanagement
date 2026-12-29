@extends('layouts.app')
@section('title', $student ? 'Edit Student' : 'Add Student')
@section('breadcrumb', 'Students / ' . ($student ? 'Edit' : 'Admit'))

@section('content')
<x-page-header :title="$student ? 'Edit Student: ' . $student->full_name : 'Admit New Student'" subtitle="Complete student profile, class assignment, and parent details." />

<form action="{{ $student ? route('students.update', $student) : route('students.store') }}" method="POST" enctype="multipart/form-data" class="sms-card p-6 space-y-6">
    @csrf
    @if($student) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div><label class="sms-label">Full Name *</label><input type="text" name="full_name" value="{{ old('full_name', $student->full_name ?? '') }}" required class="sms-input"></div>
        <div><label class="sms-label">Date of Birth *</label><input type="date" name="dob" value="{{ old('dob', $student?->dob?->format('Y-m-d')) }}" required class="sms-input"></div>
        <div>
            <label class="sms-label">Gender *</label>
            <select name="gender" required class="sms-input">
                <option value="male" {{ old('gender', $student->gender ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $student->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $student->gender ?? '') === 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div><label class="sms-label">Blood Group</label><input type="text" name="blood_group" value="{{ old('blood_group', $student->blood_group ?? '') }}" placeholder="O+" class="sms-input"></div>
        <div><label class="sms-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}" class="sms-input"></div>
        @if(!$student)
            <div><label class="sms-label">Email (Optional)</label><input type="email" name="email" value="{{ old('email') }}" class="sms-input"></div>
            <div><label class="sms-label">Admission Date *</label><input type="date" name="admission_date" value="{{ old('admission_date', now()->toDateString()) }}" required class="sms-input"></div>
            <div><label class="sms-label">Previous School</label><input type="text" name="previous_school" value="{{ old('previous_school') }}" class="sms-input"></div>
        @else
            <div>
                <label class="sms-label">Status *</label>
                <select name="status" class="sms-input">
                    @foreach(['active', 'inactive', 'transferred', 'graduated'] as $st)
                        <option value="{{ $st }}" {{ $student->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="sms-label">Roll Number</label><input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" class="sms-input"></div>
        @endif
        <div><label class="sms-label">Emergency Contact</label><input type="text" name="emergency_contact" value="{{ old('emergency_contact', $student->emergency_contact ?? '') }}" class="sms-input"></div>
        <div>
            <label class="sms-label">Class (5th–10th) *</label>
            <select name="current_class_id" required class="sms-input">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ old('current_class_id', $student->current_class_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="sms-label">Division *</label>
            <select name="current_division_id" required class="sms-input">
                @foreach($classes->flatMap->divisions as $d)
                    <option value="{{ $d->id }}" {{ old('current_division_id', $student->current_division_id ?? '') == $d->id ? 'selected' : '' }}>{{ $d->schoolClass->name ?? '' }} - {{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        @if(!$student)
        <div>
            <label class="sms-label">Academic Year *</label>
            <select name="current_academic_year_id" required class="sms-input">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $ay->is_current ? 'selected' : '' }}>{{ $ay->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="md:col-span-2"><label class="sms-label">Residential Address</label><input type="text" name="address" value="{{ old('address', $student->address ?? '') }}" class="sms-input"></div>
        <div><label class="sms-label">Photo</label><input type="file" name="photo" accept="image/*" class="sms-input"></div>
    </div>

    @if(!$student)
    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
        <h3 class="text-sm font-semibold mb-3">Parent / Guardian Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div><label class="sms-label">Parent Name *</label><input type="text" name="parent_name" value="{{ old('parent_name') }}" required class="sms-input"></div>
            <div><label class="sms-label">Relation</label><input type="text" name="parent_relation" value="{{ old('parent_relation', 'Father') }}" class="sms-input"></div>
            <div><label class="sms-label">Parent Phone *</label><input type="text" name="parent_phone" value="{{ old('parent_phone') }}" required class="sms-input"></div>
            <div><label class="sms-label">Parent Email</label><input type="email" name="parent_email" value="{{ old('parent_email') }}" class="sms-input"></div>
        </div>
    </div>
    @endif

    <div class="flex items-center gap-3">
        <button type="submit" class="sms-btn-primary">{{ $student ? 'Update Student' : 'Admit Student' }}</button>
        <a href="{{ route('students.index') }}" class="sms-btn-secondary">Cancel</a>
    </div>
</form>
@endsection
