@extends('layouts.guest')
@section('title', 'Forgot Password — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#FAF8F4] dark:bg-[#121010]">
    <div class="w-full max-w-md animate-fade-up">
        <div class="sms-card p-8 border-t-4 border-[#991B1B]">
            <div class="w-12 h-12 rounded-xl bg-[#991B1B] text-[#F5C55B] flex items-center justify-center mb-4 shadow">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
            <h1 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white mb-1">Forgot Password?</h1>
            <p class="text-xs text-stone-500 mb-5">Enter your registered email address and we will generate a secure password reset link.</p>

            @if(session('status'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-xs text-emerald-700 dark:text-emerald-300 space-y-2.5">
                    <p class="font-medium">{{ session('status') }}</p>
                    @if(session('reset_url'))
                        <a href="{{ session('reset_url') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Open Reset Password Page
                        </a>
                    @endif
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-xs text-rose-700 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="sms-label">Registered Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="sms-input py-2.5" placeholder="you@school.edu">
                </div>
                <button type="submit" class="sms-btn-primary w-full py-2.5">Generate Reset Link</button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <a href="{{ route('login') }}" class="font-semibold text-blue-800 dark:text-amber-400 hover:underline">← Back to Sign In</a>
                <a href="{{ route('register') }}" class="font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-white">Create Account</a>
            </div>
        </div>
    </div>
</div>
@endsection
