@extends('layouts.guest')
@section('title', 'Student Login — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
@php $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'); @endphp

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12" x-data="{ showPass: false, submitting: false }">
    <!-- Left Visual Panel -->
    <div class="hidden lg:flex lg:col-span-6 relative overflow-hidden bg-[#171313] text-white flex-col justify-between p-12">
        <img src="{{ asset('images/gallery/school-01.png') }}" alt="Student Portal" class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(23,19,19,0.92) 0%, rgba(10,92,57,0.78) 65%, rgba(153,27,27,0.55) 100%);"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/school-logo.png') }}" alt="{{ $schoolName }} Logo" class="h-14 w-auto object-contain shrink-0">
                <div>
                    <div class="font-serif-title font-bold text-lg">{{ $schoolName }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-[#F5C55B] font-semibold">Student Portal</div>
                </div>
            </a>
            <a href="{{ route('login') }}" class="text-xs font-semibold bg-white/10 hover:bg-white/20 px-3.5 py-2 rounded-lg border border-white/15 transition">← All Portals</a>
        </div>

        <div class="relative z-10 max-w-md space-y-4 my-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#D99B26]/20 border border-[#D99B26]/40 text-[#F5C55B] text-xs font-bold uppercase tracking-wider">
                Classes 5th to 10th
            </span>
            <h1 class="font-serif-title text-4xl font-bold leading-tight">
                Your Learning Hub, <span class="text-[#F5C55B]">Anytime.</span>
            </h1>
            <p class="text-sm text-stone-200 leading-relaxed">
                Check your daily attendance, weekly timetable, homework assignments, study notes, exam results, and fee payment status in one dashboard.
            </p>
        </div>

        <div class="relative z-10 text-xs text-stone-300 border-t border-white/15 pt-4">&copy; {{ date('Y') }} {{ $schoolName }}</div>
    </div>

    <!-- Right Student Sign In Form -->
    <div class="lg:col-span-6 flex flex-col justify-center p-6 sm:p-10 bg-[#FAF8F4] dark:bg-[#121010] relative">
        <div class="absolute top-5 right-5 flex items-center gap-2">
            <a href="{{ route('login') }}" class="lg:hidden text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">← Portals</a>
            <button @click="dark = !dark; localStorage.setItem('sms_dark', dark)" type="button" class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300">
                <i data-lucide="moon" x-show="!dark" class="w-4 h-4"></i>
                <i data-lucide="sun" x-show="dark" class="w-4 h-4" x-cloak></i>
            </button>
        </div>

        <div class="w-full max-w-md mx-auto animate-fade-up">
            <div class="sms-card p-8 border-t-4 border-[#0A5C39]">
                <div class="mb-6">
                    <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-[#0A5C39] dark:text-emerald-400 flex items-center justify-center mb-3">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <h2 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white">Student Sign In</h2>
                    <p class="text-xs text-stone-500 mt-1">Sign in using your Email address or Student ID.</p>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 text-xs text-emerald-700 dark:text-emerald-300 font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-xs text-rose-700 dark:text-rose-300 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" @submit="setTimeout(() => submitting = true, 10)" class="space-y-4">
                    @csrf
                    <input type="hidden" name="portal" value="student">

                    <div>
                        <label class="sms-label">Email or Student ID</label>
                        <div class="relative">
                            <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" name="email" value="{{ old('email', session('registered_email', '')) }}" required autofocus class="sms-input pl-10 py-2.5" placeholder="student@school.edu or STU20260001">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-sky-600 dark:text-amber-400 hover:underline">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input :type="showPass ? 'text' : 'password'" name="password" required class="sms-input pl-10 pr-10 py-2.5" placeholder="Enter your password">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                                <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                            </button>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600"> Remember me
                    </label>

                    <button type="submit" :disabled="submitting" class="w-full py-3 rounded-lg bg-[#0A5C39] hover:bg-[#084a2d] text-white font-bold text-sm shadow transition">
                        <span x-show="!submitting">Sign In to Student Portal</span>
                        <span x-show="submitting" x-cloak>Signing in...</span>
                    </button>
                </form>

                <!-- Create New Account Option (Student Only) -->
                <div class="mt-6 pt-5 border-t border-stone-100 dark:border-stone-800 text-center space-y-2">
                    <p class="text-xs text-stone-500">Don't have a student account yet?</p>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 w-full py-2.5 rounded-lg border-2 border-[#991B1B] text-[#991B1B] dark:text-[#F5C55B] dark:border-[#D99B26] hover:bg-[#991B1B] hover:text-white font-bold text-xs transition">
                        <i data-lucide="user-plus" class="w-4 h-4"></i> Create New Account
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
