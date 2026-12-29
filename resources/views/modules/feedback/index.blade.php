@extends('layouts.app')
@section('title', 'Feedback & Complaints')
@section('breadcrumb', 'Communication / Feedback & Complaints')
@section('content')
<x-page-header title="Feedback & Complaints" subtitle="Submit feedback or track complaint resolution." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Submit Feedback / Complaint</h2>
        <form action="{{ route('feedback.store') }}" method="POST" class="space-y-3">
            @csrf
            <select name="type" class="sms-input"><option value="feedback">Feedback</option><option value="complaint">Complaint</option></select>
            <input type="text" name="category" placeholder="Category (Academic, Transport, Facility)" required class="sms-input">
            <input type="text" name="subject" placeholder="Subject" required class="sms-input">
            <textarea name="message" rows="3" placeholder="Your message..." required class="sms-input"></textarea>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_anonymous" value="1" class="rounded text-brand-600"> Submit Anonymously</label>
            <button class="sms-btn-primary w-full">Submit</button>
        </form>
    </div>
    <div class="space-y-3 lg:col-span-2">
        @foreach($items as $it)
        <div class="sms-card p-4 text-xs">
            <div class="flex justify-between items-center"><strong class="text-sm">{{ $it->subject }}</strong><x-badge :type="$it->status === 'resolved' ? 'success' : 'warning'">{{ ucfirst($it->status) }}</x-badge></div>
            <p class="text-slate-500 mt-1">{{ $it->message }}</p>
            @if($it->admin_response)<p class="mt-2 p-2 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300"><strong>Response:</strong> {{ $it->admin_response }}</p>@endif
            @if($isAdmin)
            <form action="{{ route('feedback.respond', $it) }}" method="POST" class="mt-2 flex gap-2">
                @csrf
                <select name="status" class="sms-input w-28 py-1 text-xs"><option value="in_review">In Review</option><option value="resolved">Resolved</option><option value="closed">Closed</option></select>
                <input type="text" name="admin_response" placeholder="Write response..." class="sms-input flex-1 py-1 text-xs">
                <button class="sms-btn-secondary py-1 text-xs">Update</button>
            </form>
            @endif
        </div>
        @endforeach
        {{ $items->links() }}
    </div>
</div>
@endsection
