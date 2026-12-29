@extends('layouts.guest')
@section('title', 'Student Registration — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
@php
    $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner');
    $schoolCode = \App\Models\SchoolSetting::getValue('school_code', 'EPHS-510');
@endphp

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12"
     x-data="{
        password: '',
        confirm: '',
        showPass: false,
        submitting: false
     }">

    <!-- Left Photographic Panel -->
    <div class="hidden lg:flex lg:col-span-5 xl:col-span-6 relative overflow-hidden bg-[#171313] text-white flex-col justify-between p-12">
        <img src="{{ asset('images/campus-hero-chandneshwar.jpg') }}" alt="{{ $schoolName }}" class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(23,19,19,0.92) 0%, rgba(10,92,57,0.78) 65%, rgba(153,27,27,0.55) 100%);"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                <img src="{{ asset('images/school-logo.png') }}" alt="{{ $schoolName }} Logo" class="h-14 w-auto object-contain shrink-0">
                <div>
                    <div class="font-serif-title font-bold text-xl leading-tight">{{ $schoolName }}</div>
                    <div class="text-[11px] uppercase tracking-[0.16em] text-[#F5C55B] font-semibold">Classes 5th to 10th · {{ $schoolCode }}</div>
                </div>
            </a>
            <a href="{{ route('login.student') }}" class="text-xs font-semibold text-stone-200 hover:text-[#F5C55B] bg-white/10 hover:bg-white/15 px-3.5 py-2 rounded-lg border border-white/15 transition">
                ← Student Sign In
            </a>
        </div>

        <div class="relative z-10 max-w-lg space-y-5 my-auto">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D99B26]/20 border border-[#D99B26]/40 text-[#F5C55B] text-xs font-bold uppercase tracking-wider">
                Student Registration
            </span>
            <h1 class="font-serif-title text-4xl font-bold leading-tight">
                Create Your <span class="text-[#F5C55B]">Student Account</span>
            </h1>
            <p class="text-stone-200 text-sm leading-relaxed">
                Register once with your class, email, and mobile number. The system will generate your unique <strong>Student ID</strong> automatically.
            </p>
            <div class="p-4 rounded-lg bg-white/10 border border-white/15 text-xs text-stone-200">
                <strong>Note for Staff:</strong> Teachers, Accountants, and Librarians do <em>not</em> need to create an account here. Their login credentials are created by the <strong>School Admin</strong>.
            </div>
        </div>

        <div class="relative z-10 text-xs text-stone-300 border-t border-white/15 pt-5">&copy; {{ date('Y') }} {{ $schoolName }}</div>
    </div>

    <!-- Right Student Registration Form -->
    <div class="lg:col-span-7 xl:col-span-6 flex flex-col justify-center p-6 sm:p-10 bg-[#FAF8F4] dark:bg-[#121010] relative">
        <div class="absolute top-5 right-5 flex items-center gap-2">
            <a href="{{ route('login.student') }}" class="lg:hidden text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">← Sign In</a>
            <button @click="dark = !dark; localStorage.setItem('sms_dark', dark)" type="button" class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300">
                <i data-lucide="moon" x-show="!dark" class="w-4 h-4"></i>
                <i data-lucide="sun" x-show="dark" class="w-4 h-4" x-cloak></i>
            </button>
        </div>

        <div class="w-full max-w-lg mx-auto animate-fade-up">
            <div class="sms-card p-6 sm:p-8 border-t-4 border-[#0A5C39]">
                <div class="mb-5">
                    <h2 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white">Create New Student Account</h2>
                    <p class="text-xs text-stone-500 mt-1">Fill in your details below to register for Class 5th to 10th.</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 text-xs text-rose-700 dark:text-rose-300">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" @submit="setTimeout(() => submitting = true, 10)" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="sms-label">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="sms-input py-2.5" placeholder="Aarav Sharma">
                        </div>
                        <div>
                            <label class="sms-label">Phone Number *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="sms-input py-2.5" placeholder="9876543210">
                        </div>
                    </div>

                    <div>
                        <label class="sms-label">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="sms-input py-2.5" placeholder="student@example.com">
                    </div>

                    <div>
                        <label class="sms-label">Select Class (5th – 10th) *</label>
                        <select name="school_class_id" required class="sms-input py-2.5">
                            <option value="">-- Choose Your Class --</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}" {{ old('school_class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="sms-label">Password (min 8 chars) *</label>
                            <div class="relative">
                                <input x-model="password" :type="showPass ? 'text' : 'password'" name="password" required minlength="8" class="sms-input py-2.5 pr-9" placeholder="••••••••">
                                <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                                    <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="sms-label">Confirm Password *</label>
                            <input x-model="confirm" :type="showPass ? 'text' : 'password'" name="password_confirmation" required minlength="8" class="sms-input py-2.5" placeholder="••••••••">
                        </div>
                    </div>

                    <div x-show="confirm.length > 0" class="text-[11px] font-semibold" :class="password === confirm ? 'text-emerald-600' : 'text-rose-600'">
                        <span x-show="password === confirm">✓ Passwords match</span>
                        <span x-show="password !== confirm">✗ Passwords do not match</span>
                    </div>

                    <button type="submit" :disabled="submitting" class="w-full py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm shadow transition">
                        <span x-show="!submitting" class="inline-flex items-center gap-2"><i data-lucide="user-plus" class="w-4 h-4"></i> Create Student Account</span>
                        <span x-show="submitting" x-cloak>Creating account...</span>
                    </button>
                </form>

                <p class="text-xs text-center text-slate-500 mt-5">
                    Already have a student account?
                    <a href="{{ route('login.student') }}" class="font-bold text-sky-600 dark:text-amber-400 hover:underline">Sign In here →</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
