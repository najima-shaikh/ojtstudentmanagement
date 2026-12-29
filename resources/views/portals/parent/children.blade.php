@extends('layouts.app')
@section('title', 'My Children')
@section('breadcrumb', 'Parent Portal / My Children')
@section('content')
<x-page-header title="Linked Children" subtitle="Select a child to view attendance, report cards, fees, and remarks." />
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($children as $child)
    <div class="sms-card p-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base">{{ $child->full_name }}</h3>
            <p class="text-xs text-slate-500">{{ $child->student_uid }} · {{ $child->currentClass->name ?? '' }} {{ $child->currentDivision->name ?? '' }}</p>
        </div>
        <a href="{{ route('portal.parent.children.show', $child) }}" class="sms-btn-primary text-xs">Open Profile</a>
    </div>
    @endforeach
</div>
@endsection
