@extends('layouts.app')
@section('title', 'Study Materials')
@section('breadcrumb', 'Student Portal / Study Materials')
@section('content')
<x-page-header title="Study Materials & Notes" subtitle="Download notes, PDFs, and worksheets for your class." />
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($materials as $m)
    <div class="sms-card p-5 flex flex-col justify-between">
        <div>
            <x-badge type="info">{{ strtoupper($m->material_type) }}</x-badge>
            <span class="text-xs text-slate-400 ml-2">{{ $m->subject->name ?? '' }}</span>
            <h3 class="font-semibold mt-2">{{ $m->title }}</h3>
            <p class="text-xs text-slate-500 mt-1">{{ $m->description }}</p>
        </div>
        <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" class="sms-btn-secondary text-xs mt-4">Download File</a>
    </div>
    @empty
    <p class="text-sm text-slate-500">No study materials uploaded yet.</p>
    @endforelse
</div>
@endsection
