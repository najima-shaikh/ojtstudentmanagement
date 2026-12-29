@extends('layouts.app')
@section('title', 'My Profile')
@section('breadcrumb', 'Account / Profile & Security')

@section('content')
<x-page-header title="Profile & Security" subtitle="Manage your personal information, language preference, and password." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-6 lg:col-span-2">
        <h2 class="text-base font-semibold mb-4">Personal Details</h2>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="sms-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="sms-input">
                </div>
                <div>
                    <label class="sms-label">Email (Read-Only)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="sms-input opacity-60">
                </div>
                <div>
                    <label class="sms-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="sms-input">
                </div>
                <div>
                    <label class="sms-label">Language</label>
                    <select name="locale" class="sms-input">
                        <option value="en" {{ $user->locale === 'en' ? 'selected' : '' }}>English</option>
                        <option value="hi" {{ $user->locale === 'hi' ? 'selected' : '' }}>Hindi (हिन्दी)</option>
                        <option value="mr" {{ $user->locale === 'mr' ? 'selected' : '' }}>Marathi (मराठी)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="sms-label">Profile Photo</label>
                    <input type="file" name="avatar" accept="image/*" class="sms-input">
                </div>
            </div>
            <button type="submit" class="sms-btn-primary">Save Profile</button>
        </form>
    </div>

    <div class="sms-card p-6">
        <h2 class="text-base font-semibold mb-4">Change Password</h2>
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="sms-label">Current Password</label>
                <input type="password" name="current_password" required class="sms-input">
            </div>
            <div>
                <label class="sms-label">New Password</label>
                <input type="password" name="password" required class="sms-input">
            </div>
            <div>
                <label class="sms-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" required class="sms-input">
            </div>
            <button type="submit" class="sms-btn-primary w-full">Update Password</button>
        </form>
    </div>
</div>

<div class="sms-card p-6 mt-6">
    <h2 class="text-base font-semibold mb-4">Recent Login History</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="sms-table-th">Date & Time</th>
                    <th class="sms-table-th">IP Address</th>
                    <th class="sms-table-th">Status</th>
                    <th class="sms-table-th">Device / Browser</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loginHistories as $log)
                <tr>
                    <td class="sms-table-td">{{ $log->logged_in_at?->format('d M Y, h:i A') }}</td>
                    <td class="sms-table-td font-mono text-xs">{{ $log->ip_address }}</td>
                    <td class="sms-table-td">
                        <x-badge :type="$log->status === 'success' ? 'success' : 'danger'">{{ ucfirst($log->status) }}</x-badge>
                    </td>
                    <td class="sms-table-td text-xs text-slate-500 max-w-md truncate">{{ $log->user_agent }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="sms-table-td text-center text-slate-500">No login records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
