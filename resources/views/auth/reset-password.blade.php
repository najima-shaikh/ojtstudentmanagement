@extends('layouts.guest')
@section('title', 'Set New Password — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#FAF8F4] dark:bg-[#121010]" x-data="{ showPass: false }">
    <div class="w-full max-w-md animate-fade-up">
        <div class="sms-card p-8 border-t-4 border-[#991B1B]">
            <div class="w-12 h-12 rounded-xl bg-[#991B1B] text-[#F5C55B] flex items-center justify-center mb-4 shadow">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <h1 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white mb-1">Set New Password</h1>
            <p class="text-xs text-stone-500 mb-5">Choose a strong new password (at least 8 characters).</p>

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-xs text-rose-700 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="sms-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="sms-input py-2.5">
                </div>
                <div>
                    <label class="sms-label">New Password</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" required minlength="8" class="sms-input py-2.5 pr-10" placeholder="••••••••">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                            <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="sms-label">Confirm New Password</label>
                    <input :type="showPass ? 'text' : 'password'" name="password_confirmation" required minlength="8" class="sms-input py-2.5" placeholder="••••••••">
                </div>
                <button type="submit" class="sms-btn-primary w-full py-2.5">Update Password &amp; Sign In</button>
            </form>
        </div>
    </div>
</div>
@endsection
