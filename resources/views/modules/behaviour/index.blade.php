@extends('layouts.app')
@section('title', 'Behaviour & Discipline')
@section('breadcrumb', 'Student Development / Behaviour')
@section('content')
<x-page-header title="Behaviour & Discipline Management" subtitle="Log positive remarks, disciplinary incidents, and counselling notes." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Record Behaviour Note</h2>
        <form action="{{ route('behaviour.store') }}" method="POST" class="space-y-3">
            @csrf
            <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
            <select name="record_type" class="sms-input"><option value="positive">Positive</option><option value="disciplinary">Disciplinary</option><option value="counselling">Counselling</option></select>
            <input type="date" name="incident_date" value="{{ now()->toDateString() }}" required class="sms-input">
            <input type="text" name="title" placeholder="Summary Title" required class="sms-input">
            <textarea name="description" rows="2" placeholder="Details" required class="sms-input"></textarea>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="parent_notified" value="1" class="rounded text-brand-600"> Notify Parent</label>
            <button class="sms-btn-primary w-full">Save Record</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <div class="space-y-3">
            @foreach($records as $r)
            <div class="p-3 rounded-lg border border-slate-200 dark:border-slate-800 text-xs">
                <div class="flex justify-between"><strong>{{ $r->student->full_name ?? '' }} — {{ $r->title }}</strong><x-badge :type="$r->record_type === 'positive' ? 'success' : 'warning'">{{ ucfirst($r->record_type) }}</x-badge></div>
                <p class="text-slate-500 mt-1">{{ $r->description }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection
