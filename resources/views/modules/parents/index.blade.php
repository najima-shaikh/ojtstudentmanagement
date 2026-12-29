@extends('layouts.app')
@section('title', 'Parents')
@section('breadcrumb', 'People / Parent Management')

@section('content')
<x-page-header title="Parent Management" subtitle="Manage parent/guardian accounts and link them to students." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Add Parent</h2>
        <form action="{{ route('parents.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Full Name *</label><input type="text" name="full_name" required class="sms-input"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="sms-label">Relation *</label><input type="text" name="relation" value="Father" required class="sms-input"></div>
                <div><label class="sms-label">Phone *</label><input type="text" name="phone" required class="sms-input"></div>
            </div>
            <div><label class="sms-label">Email (Creates Portal Login)</label><input type="email" name="email" class="sms-input"></div>
            <div><label class="sms-label">Occupation</label><input type="text" name="occupation" class="sms-input"></div>
            <div>
                <label class="sms-label">Link Students</label>
                <select name="student_ids[]" multiple class="sms-input h-28">
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->student_uid }})</option>
                    @endforeach
                </select>
            </div>
            <button class="sms-btn-primary w-full">Save Parent</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search parent..." class="sms-input max-w-xs">
            <button class="sms-btn-secondary">Search</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="sms-table-th">Parent</th>
                        <th class="sms-table-th">Contact</th>
                        <th class="sms-table-th">Linked Students</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parents as $p)
                    <tr>
                        <td class="sms-table-td font-medium">{{ $p->full_name }} <span class="text-xs text-slate-400">({{ $p->relation }})</span></td>
                        <td class="sms-table-td text-xs"><div>{{ $p->phone }}</div><div class="text-slate-400">{{ $p->email }}</div></td>
                        <td class="sms-table-td text-xs">
                            @foreach($p->students as $s)
                                <x-badge type="brand">{{ $s->full_name }} ({{ $s->currentClass->name ?? '' }})</x-badge>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $parents->links() }}</div>
    </div>
</div>
@endsection
