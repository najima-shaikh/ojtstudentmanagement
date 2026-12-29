@extends('layouts.guest')
@section('title', 'Select Login Portal — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
@php
    $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner');
    $schoolCode = \App\Models\SchoolSetting::getValue('school_code', 'EPHS-510');
@endphp

<div class="min-h-screen relative flex flex-col justify-center items-center px-4 py-12 bg-[#171313] overflow-hidden">
    <!-- Background Campus Photo -->
    <img src="{{ asset('images/campus-hero-chandneshwar.jpg') }}" alt="{{ $schoolName }}" class="absolute inset-0 w-full h-full object-cover object-center opacity-30">
    <div class="absolute inset-0 bg-gradient-to-b from-[#171313]/92 via-[#171313]/82 to-[#7F1D1D]/80"></div>

    <!-- Top Back Link -->
    <div class="relative z-10 w-full max-w-5xl flex items-center justify-between mb-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/school-logo.png') }}" alt="{{ $schoolName }} Logo" class="h-14 w-auto object-contain shrink-0 group-hover:scale-105 transition">
            <div class="text-white">
                <div class="font-serif-title font-bold text-lg leading-tight">{{ $schoolName }}</div>
                <div class="text-[11px] uppercase tracking-[0.14em] text-[#F5C55B] font-semibold">Classes 5th to 10th · {{ $schoolCode }}</div>
            </div>
        </a>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-200 hover:text-[#F5C55B] bg-white/10 hover:bg-white/15 px-4 py-2 rounded-lg border border-white/15 transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Website
        </a>
    </div>

    <!-- Portal Header -->
    <div class="relative z-10 text-center max-w-2xl mb-10 text-white animate-fade-up">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#D99B26]/15 border border-[#D99B26]/40 text-[#F5C55B] text-xs font-bold uppercase tracking-wider mb-3">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Choose Your Sign In Portal
        </span>
        <h1 class="font-serif-title text-3xl sm:text-4xl font-bold leading-tight">
            School Management <span class="text-[#F5C55B]">Login Portals</span>
        </h1>
        <p class="text-sm text-stone-300 mt-2">
            Please select your dedicated portal below to sign in securely.
        </p>
    </div>

    @if(session('success'))
        <div class="relative z-10 w-full max-w-2xl mb-6 p-4 rounded-xl bg-emerald-500/15 border border-emerald-400/40 text-emerald-200 text-sm text-center font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- 3 Separate Portal Cards -->
    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 md:grid-cols-3 gap-6 animate-fade-up">
        <!-- 1. Student Login -->
        <a href="{{ route('login.student') }}" class="group bg-white dark:bg-[#1a1616] rounded-xl p-7 shadow-xl border-t-4 border-[#0A5C39] hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-14 h-14 rounded-xl bg-emerald-50 text-[#0A5C39] dark:bg-emerald-950/60 dark:text-emerald-400 flex items-center justify-center mb-5 group-hover:scale-105 transition">
                    <i data-lucide="graduation-cap" class="w-7 h-7"></i>
                </div>
                <h2 class="font-serif-title text-xl font-bold text-[#171313] dark:text-white">Student Login</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-2 leading-relaxed">
                    Access your attendance, timetable, homework, exam results, report cards, and fee receipts.
                </p>
                <div class="mt-4 text-[11px] font-semibold text-[#0A5C39] dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-3 py-1.5 rounded-lg inline-block">
                    New Student? Create Account Available
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs font-bold text-[#991B1B] dark:text-[#F5C55B]">
                <span>/studentlogin</span>
                <span class="inline-flex items-center gap-1 group-hover:translate-x-1 transition">Continue <i data-lucide="arrow-right" class="w-4 h-4"></i></span>
            </div>
        </a>

        <!-- 2. Staff Login (Teachers, Accountant, Librarians) -->
        <a href="{{ route('login.staff') }}" class="group bg-white dark:bg-[#1a1616] rounded-xl p-7 shadow-xl border-t-4 border-[#D99B26] hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-14 h-14 rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-[#F5C55B] flex items-center justify-center mb-5 group-hover:scale-105 transition">
                    <i data-lucide="briefcase" class="w-7 h-7"></i>
                </div>
                <h2 class="font-serif-title text-xl font-bold text-[#171313] dark:text-white">Staff Login</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-2 leading-relaxed">
                    Common login portal for <strong>Teachers</strong>, <strong>Accountant</strong> &amp; <strong>Librarians</strong> using your Admin-issued Login ID or Email.
                </p>
                <div class="mt-4 text-[11px] font-semibold text-amber-800 dark:text-[#F5C55B] bg-amber-50 dark:bg-amber-950/40 px-3 py-1.5 rounded-lg inline-block">
                    Admin-Issued Credentials Only
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs font-bold text-[#991B1B] dark:text-[#F5C55B]">
                <span>/stafflogin</span>
                <span class="inline-flex items-center gap-1 group-hover:translate-x-1 transition">Continue <i data-lucide="arrow-right" class="w-4 h-4"></i></span>
            </div>
        </a>

        <!-- 3. Admin Login -->
        <a href="{{ route('login.admin') }}" class="group bg-white dark:bg-[#1a1616] rounded-xl p-7 shadow-xl border-t-4 border-[#991B1B] hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between">
            <div>
                <div class="w-14 h-14 rounded-xl bg-red-50 text-[#991B1B] dark:bg-red-950/60 dark:text-red-300 flex items-center justify-center mb-5 group-hover:scale-105 transition">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <h2 class="font-serif-title text-xl font-bold text-[#171313] dark:text-white">Admin Login</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400 mt-2 leading-relaxed">
                    Restricted portal for the <strong>School Administrator</strong> to manage students, 30 teachers, 2 librarians, fees, exams, and settings.
                </p>
                <div class="mt-4 text-[11px] font-semibold text-[#991B1B] dark:text-red-300 bg-red-50 dark:bg-red-950/40 px-3 py-1.5 rounded-lg inline-block">
                    Authorized Admin Only
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between text-xs font-bold text-[#991B1B] dark:text-[#F5C55B]">
                <span>/adminlogin</span>
                <span class="inline-flex items-center gap-1 group-hover:translate-x-1 transition">Continue <i data-lucide="arrow-right" class="w-4 h-4"></i></span>
            </div>
        </a>
    </div>

    <p class="relative z-10 text-xs text-slate-400 mt-10">
        &copy; {{ date('Y') }} {{ $schoolName }} — Secure School Management System
    </p>
</div>
@endsection
