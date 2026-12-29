@extends('layouts.guest')
@section('title', 'Admin Login — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
@php $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'); @endphp

<div class="min-h-screen flex flex-col justify-center items-center p-6 bg-[#171313] relative overflow-hidden" x-data="{ showPass: false, submitting: false }">
    <img src="{{ asset('images/campus-hero-chandneshwar.jpg') }}" alt="{{ $schoolName }}" class="absolute inset-0 w-full h-full object-cover object-center opacity-20">
    <div class="absolute inset-0 bg-gradient-to-br from-[#171313]/95 via-[#171313]/88 to-[#7F1D1D]/82"></div>

    <div class="relative z-10 w-full max-w-md animate-fade-up">
        <div class="flex items-center justify-between mb-6 text-white">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/school-logo.png') }}" alt="{{ $schoolName }} Logo" class="h-12 w-auto object-contain shrink-0">
                <span class="font-serif-title font-bold text-base">{{ $schoolName }}</span>
            </a>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-stone-300 hover:text-[#F5C55B]">← All Portals</a>
        </div>

        <div class="bg-white dark:bg-[#1a1616] rounded-xl shadow-2xl p-8 border-t-4 border-[#991B1B]">
            <div class="mb-6 text-center">
                <div class="w-12 h-12 rounded-xl bg-[#991B1B] text-[#F5C55B] flex items-center justify-center mx-auto mb-3 shadow">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <h1 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white">Admin Sign In</h1>
                <p class="text-xs text-stone-500 mt-1">Restricted access for the School Administrator only.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-xs text-rose-700 dark:text-rose-300 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" @submit="setTimeout(() => submitting = true, 10)" class="space-y-4">
                @csrf
                <input type="hidden" name="portal" value="admin">

                <div>
                    <label class="sms-label">Admin Email or Login ID</label>
                    <div class="relative">
                        <i data-lucide="shield" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="email" value="{{ old('email') }}" required autofocus class="sms-input pl-10 py-2.5" placeholder="admin@school.edu or ADMIN001">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-800 dark:text-amber-400 hover:underline">Forgot password?</a>
                    </div>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input :type="showPass ? 'text' : 'password'" name="password" required class="sms-input pl-10 pr-10 py-2.5" placeholder="Enter admin password">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                            <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                        </button>
                    </div>
                </div>

                <button type="submit" :disabled="submitting" class="sms-btn-primary w-full py-3 text-sm">
                    <span x-show="!submitting" class="inline-flex items-center gap-2"><i data-lucide="lock-open" class="w-4 h-4"></i> Sign In as Administrator</span>
                    <span x-show="submitting" x-cloak>Verifying...</span>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 text-center text-[11px] text-slate-400">
                All admin login attempts are monitored and recorded in Security Audit Logs.
            </div>
        </div>
    </div>
</div>
@endsection
