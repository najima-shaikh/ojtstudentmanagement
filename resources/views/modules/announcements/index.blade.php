@extends('layouts.app')
@section('title', 'Announcements')
@section('breadcrumb', 'Communication / Announcements')
@section('content')
<x-page-header title="School Announcements" subtitle="Broadcast notices to students, parents, and teachers." />
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @if(auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'principal', 'teacher']))
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-3">Post Announcement</h2>
        <form action="{{ route('announcements.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="text" name="title" placeholder="Title" required class="sms-input">
            <select name="target_role" class="sms-input"><option value="all">All Users</option><option value="student">Students</option><option value="parent">Parents</option><option value="teacher">Teachers</option></select>
            <textarea name="content" rows="4" placeholder="Announcement details..." required class="sms-input"></textarea>
            <button class="sms-btn-primary w-full">Publish</button>
        </form>
    </div>
    @endif
    <div class="space-y-3 lg:col-span-2">
        @foreach($announcements as $ann)
        <div class="sms-card p-5">
            <div class="flex justify-between items-start"><h3 class="font-bold">{{ $ann->title }}</h3><x-badge type="info">{{ ucfirst($ann->target_role) }}</x-badge></div>
            <p class="text-xs text-slate-600 dark:text-slate-300 mt-2">{{ $ann->content }}</p>
            <p class="text-[11px] text-slate-400 mt-2">Posted by {{ $ann->creator->name ?? 'Admin' }} · {{ $ann->created_at->diffForHumans() }}</p>
        </div>
        @endforeach
        {{ $announcements->links() }}
    </div>
</div>
@endsection
