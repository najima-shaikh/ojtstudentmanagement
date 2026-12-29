@extends('layouts.app')
@section('title', 'Notifications')
@section('breadcrumb', 'Communication / Notifications')
@section('content')
<x-page-header title="Notification Center" subtitle="Your alerts, reminders, and updates.">
    <x-slot:actions>
        <form action="{{ route('notifications.read-all') }}" method="POST">@csrf<button class="sms-btn-secondary">Mark All Read</button></form>
    </x-slot:actions>
</x-page-header>
<div class="sms-card divide-y divide-slate-100 dark:divide-slate-800">
    @forelse($notifications as $n)
    <div class="p-4 flex items-center justify-between gap-4 {{ $n->is_read ? 'opacity-60' : 'bg-brand-50/30 dark:bg-brand-950/10' }}">
        <div>
            <div class="font-semibold text-sm">{{ $n->title }}</div>
            <div class="text-xs text-slate-500">{{ $n->message }}</div>
            <div class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
        </div>
        @if(!$n->is_read)
        <form action="{{ route('notifications.read', $n) }}" method="POST">@csrf<button class="sms-btn-secondary text-xs py-1">Mark Read</button></form>
        @endif
    </div>
    @empty
    <div class="p-8 text-center text-sm text-slate-500">No notifications yet.</div>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
