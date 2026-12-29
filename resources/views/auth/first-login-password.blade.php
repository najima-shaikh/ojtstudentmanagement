@extends('layouts.guest')
@section('title', 'Change Temporary Password — EduPulse SMS')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#FAF8F4] dark:bg-[#121010]" x-data="{ showPass: false }">
    <div class="w-full max-w-md animate-fade-up">
        <div class="sms-card p-8 border-t-4 border-[#D99B26]">
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-[#F5C55B] flex items-center justify-center mb-4">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
            <h1 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white mb-1">First-Time Password Change</h1>
            <p class="text-xs text-stone-500 mb-5">
                Welcome, <strong>{{ $user->name }}</strong> ({{ $user->login_id ?? $user->email }}). For your security, please replace the temporary password given by the Admin with your own password.
            </p>

            @if(session('info'))
                <div class="mb-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 font-medium">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-medium">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('first-login.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="sms-label">Temporary Password (Given by Admin) *</label>
                    <input type="password" name="current_password" required class="sms-input py-2.5" placeholder="Enter temporary password">
                </div>
                <div>
                    <label class="sms-label">New Password (min 8 chars) *</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" required minlength="8" class="sms-input py-2.5 pr-10" placeholder="Choose a new strong password">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                            <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="sms-label">Confirm New Password *</label>
                    <input :type="showPass ? 'text' : 'password'" name="password_confirmation" required minlength="8" class="sms-input py-2.5" placeholder="Re-enter new password">
                </div>
                <button type="submit" class="sms-btn-primary w-full py-3">Save New Password &amp; Open Dashboard</button>
            </form>

            <form action="{{ route('logout') }}" method="POST" class="mt-4 text-center">
                @csrf
                <button class="text-xs text-slate-500 hover:text-rose-600 font-semibold">Sign out</button>
            </form>
        </div>
    </div>
</div>
@endsection
