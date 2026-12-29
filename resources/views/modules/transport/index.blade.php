@extends('layouts.app')
@section('title', 'Transport Management')
@section('breadcrumb', 'Logistics / Transport')
@section('content')
<x-page-header title="Transport Management" subtitle="Manage school buses, routes, drivers, and student allocations." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="sms-card p-5 space-y-5">
        <div>
            <h2 class="text-sm font-semibold mb-2">Add Vehicle</h2>
            <form action="{{ route('transport.vehicles.store') }}" method="POST" class="space-y-2">
                @csrf
                <input type="text" name="vehicle_number" placeholder="MH-12-AB-1234" required class="sms-input">
                <div class="grid grid-cols-2 gap-2"><input type="text" name="vehicle_type" value="Bus" class="sms-input"><input type="number" name="capacity" value="40" class="sms-input"></div>
                <input type="text" name="driver_name" placeholder="Driver Name" required class="sms-input">
                <input type="text" name="driver_phone" placeholder="Driver Phone" required class="sms-input">
                <button class="sms-btn-primary w-full">Add Vehicle</button>
            </form>
        </div>
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-sm font-semibold mb-2">Create Route</h2>
            <form action="{{ route('transport.routes.store') }}" method="POST" class="space-y-2">
                @csrf
                <input type="text" name="route_name" placeholder="Route 1 - City Center" required class="sms-input">
                <select name="transport_vehicle_id" class="sms-input">@foreach($vehicles as $v)<option value="{{ $v->id }}">{{ $v->vehicle_number }}</option>@endforeach</select>
                <input type="text" name="stops" placeholder="Stop A, Stop B, Stop C" required class="sms-input">
                <input type="number" name="monthly_fee" placeholder="Monthly Fee (₹)" required class="sms-input">
                <button class="sms-btn-secondary w-full">Add Route</button>
            </form>
        </div>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <h2 class="text-sm font-semibold mb-3">Allocate Student to Route</h2>
        <form action="{{ route('transport.allocate') }}" method="POST" class="flex flex-wrap gap-2 mb-5">
            @csrf
            <select name="student_id" class="sms-input w-48">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
            <select name="transport_route_id" class="sms-input w-48">@foreach($routes as $r)<option value="{{ $r->id }}">{{ $r->route_name }}</option>@endforeach</select>
            <input type="text" name="stop_name" placeholder="Stop Name" required class="sms-input w-36">
            <button class="sms-btn-primary">Allocate</button>
        </form>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">Student</th><th class="sms-table-th">Route</th><th class="sms-table-th">Stop</th></tr></thead>
            <tbody>
                @foreach($allocations as $al)
                <tr>
                    <td class="sms-table-td font-medium">{{ $al->student->full_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $al->route->route_name ?? '' }}</td>
                    <td class="sms-table-td">{{ $al->stop_name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
