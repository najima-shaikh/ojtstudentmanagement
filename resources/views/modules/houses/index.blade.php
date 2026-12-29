@extends('layouts.app')
@section('title', 'House System')
@section('breadcrumb', 'Student Life / Houses')

@section('content')
<x-page-header title="School House System" subtitle="Manage Red, Blue, Green, and Yellow Houses, points, and annual rankings." />

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach($houses as $idx => $h)
    <div class="sms-card p-5 border-t-4" style="border-top-color: {{ $h->color_code }}">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-base">{{ $h->name }}</h3>
            <span class="text-xs font-bold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">Rank #{{ $idx + 1 }}</span>
        </div>
        <p class="text-2xl font-bold mt-2">{{ $h->points }} <span class="text-xs font-normal text-slate-500">pts</span></p>
        <p class="text-xs text-slate-500 mt-1">{{ $h->members_count }} Members</p>

        <form action="{{ route('houses.points', $h) }}" method="POST" class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
            @csrf
            <input type="number" name="points" placeholder="+/- Points" required class="sms-input text-xs py-1">
            <input type="text" name="reason" placeholder="Reason" required class="sms-input text-xs py-1">
            <input type="hidden" name="category" value="competition">
            <button class="sms-btn-secondary w-full text-xs py-1">Award Points</button>
        </form>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Assign Student to House</h2>
        <form action="{{ route('houses.assign') }}" method="POST" class="space-y-3">
            @csrf
            <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->student_uid }})</option>@endforeach</select>
            <select name="house_id" class="sms-input">@foreach($houses as $h)<option value="{{ $h->id }}">{{ $h->name }}</option>@endforeach</select>
            <button class="sms-btn-primary w-full">Assign House</button>
        </form>
    </div>
    <div class="sms-card p-5 lg:col-span-2">
        <h2 class="text-sm font-semibold mb-3">Recent House Point Awards</h2>
        <table class="w-full text-left text-xs">
            <thead><tr><th class="sms-table-th">House</th><th class="sms-table-th">Points</th><th class="sms-table-th">Reason</th><th class="sms-table-th">Date</th></tr></thead>
            <tbody>
                @foreach($pointLogs as $pl)
                <tr>
                    <td class="sms-table-td font-semibold">{{ $pl->house->name ?? '' }}</td>
                    <td class="sms-table-td font-bold text-emerald-600">+{{ $pl->points }}</td>
                    <td class="sms-table-td">{{ $pl->reason }}</td>
                    <td class="sms-table-td">{{ $pl->awarded_date->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
