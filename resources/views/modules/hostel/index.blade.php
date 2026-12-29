@extends('layouts.app')
@section('title', 'Hostel Management')
@section('breadcrumb', 'Logistics / Hostel')
@section('content')
<x-page-header title="Hostel Management" subtitle="Manage hostel rooms, capacities, and student bed allocations." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5 space-y-5">
        <div>
            <h2 class="text-sm font-semibold mb-2">Add Hostel Room</h2>
            <form action="{{ route('hostel.rooms.store') }}" method="POST" class="space-y-2">
                @csrf
                <input type="text" name="hostel_name" placeholder="Boys Hostel A" required class="sms-input">
                <div class="grid grid-cols-2 gap-2"><input type="text" name="room_number" placeholder="101" required class="sms-input"><input type="number" name="capacity" value="4" required class="sms-input"></div>
                <input type="text" name="room_type" value="Shared" class="sms-input">
                <input type="number" name="monthly_fee" value="3500" required class="sms-input">
                <button class="sms-btn-primary w-full">Add Room</button>
            </form>
        </div>
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-sm font-semibold mb-2">Allocate Student</h2>
            <form action="{{ route('hostel.allocate') }}" method="POST" class="space-y-2">
                @csrf
                <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
                <select name="hostel_room_id" class="sms-input">@foreach($rooms as $r)<option value="{{ $r->id }}">{{ $r->hostel_name }} - Rm {{ $r->room_number }} ({{ $r->occupied_beds }}/{{ $r->capacity }})</option>@endforeach</select>
                <button class="sms-btn-secondary w-full">Allocate Bed</button>
            </form>
        </div>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Hostel & Room</th><th class="sms-table-th">Allocated Date</th></tr></thead>
            <tbody>
                @foreach($allocations as $ha)
                <tr>
                    <td class="sms-table-td font-medium">{{ $ha->student->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $ha->room->hostel_name ?? '' }} — Room {{ $ha->room->room_number ?? '' }}</td>
                    <td class="sms-table-td">{{ $ha->allocated_date->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
