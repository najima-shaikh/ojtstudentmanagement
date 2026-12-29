@extends('layouts.guest')
@section('title', 'Staff Login — ' . \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'))

@section('content')
@php $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner'); @endphp

<div class="min-h-screen grid grid-cols-1 lg:grid-cols-12" x-data="{ showPass: false, submitting: false }">
    <!-- Left Visual Panel -->
    <div class="hidden lg:flex lg:col-span-6 relative overflow-hidden bg-[#171313] text-white flex-col justify-between p-12">
        <img src="{{ asset('images/gallery/school-05.png') }}" alt="Staff Portal" class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(23,19,19,0.92) 0%, rgba(127,29,29,0.78) 62%, rgba(217,155,38,0.52) 100%);"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/school-logo.png') }}" alt="{{ $schoolName }} Logo" class="h-14 w-auto object-contain shrink-0">
                <div>
                    <div class="font-serif-title font-bold text-lg">{{ $schoolName }}</div>
                    <div class="text-[11px] uppercase tracking-wider text-[#F5C55B] font-semibold">Common Staff Portal</div>
                </div>
            </a>
            <a href="{{ route('login') }}" class="text-xs font-semibold bg-white/10 hover:bg-white/20 px-3.5 py-2 rounded-lg border border-white/15 transition">← All Portals</a>
        </div>

        <div class="relative z-10 max-w-md space-y-4 my-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#D99B26]/20 border border-[#D99B26]/40 text-[#F5C55B] text-xs font-bold uppercase tracking-wider">
                Teachers · Accountant · Librarians
            </span>
            <h1 class="font-serif-title text-4xl font-bold leading-tight">
                Dedicated <span class="text-[#F5C55B]">Staff Workspace</span>
            </h1>
            <p class="text-sm text-stone-200 leading-relaxed">
                Sign in with the <strong>Login ID</strong> (e.g., <code>TCH0001</code>, <code>ACC0001</code>, <code>LIB0001</code>) or Email and temporary password provided by the School Admin.
            </p>
            <div class="p-4 rounded-lg bg-white/10 backdrop-blur-sm border border-white/15 text-xs text-stone-200 flex items-start gap-2.5">
                <i data-lucide="shield-alert" class="w-4 h-4 text-[#F5C55B] shrink-0 mt-0.5"></i>
                <span>On your <strong>first login</strong>, the system will require you to change your temporary password for security.</span>
            </div>
        </div>

        <div class="relative z-10 text-xs text-stone-300 border-t border-white/15 pt-4">&copy; {{ date('Y') }} {{ $schoolName }}</div>
    </div>

    <!-- Right Staff Sign In Form -->
    <div class="lg:col-span-6 flex flex-col justify-center p-6 sm:p-10 bg-[#FAF8F4] dark:bg-[#121010] relative">
        <div class="absolute top-5 right-5 flex items-center gap-2">
            <a href="{{ route('login') }}" class="lg:hidden text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">← Portals</a>
            <button @click="dark = !dark; localStorage.setItem('sms_dark', dark)" type="button" class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300">
                <i data-lucide="moon" x-show="!dark" class="w-4 h-4"></i>
                <i data-lucide="sun" x-show="dark" class="w-4 h-4" x-cloak></i>
            </button>
        </div>

        <div class="w-full max-w-md mx-auto animate-fade-up">
            <div class="sms-card p-8 border-t-4 border-[#D99B26]">
                <div class="mb-6">
                    <div class="w-11 h-11 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-[#F5C55B] flex items-center justify-center mb-3">
                        <i data-lucide="briefcase" class="w-6 h-6"></i>
                    </div>
                    <h2 class="font-serif-title text-2xl font-bold text-[#171313] dark:text-white">Staff Sign In</h2>
                    <p class="text-xs text-stone-500 mt-1">For Teachers, Accountant &amp; Librarians only.</p>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 text-xs text-emerald-700 font-medium">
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
                    <input type="hidden" name="portal" value="staff">

                    <div>
                        <label class="sms-label">Login ID or Official Email</label>
                        <div class="relative">
                            <i data-lucide="id-card" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" name="email" value="{{ old('email') }}" required autofocus class="sms-input pl-10 py-2.5" placeholder="TCH0001 / LIB0001 / email@school.edu">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input :type="showPass ? 'text' : 'password'" name="password" required class="sms-input pl-10 pr-10 py-2.5" placeholder="Enter temporary or updated password">
                            <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <i data-lucide="eye" x-show="!showPass" class="w-4 h-4"></i>
                                <i data-lucide="eye-off" x-show="showPass" class="w-4 h-4" x-cloak></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" :disabled="submitting" class="sms-btn-primary w-full py-3 text-sm">
                        <span x-show="!submitting">Sign In to Staff Portal</span>
                        <span x-show="submitting" x-cloak>Signing in...</span>
                    </button>
                </form>

                <!-- No Self-Registration Notice -->
                <div class="mt-6 p-3.5 rounded-xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 text-xs text-amber-800 dark:text-amber-300 flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>Staff accounts (Teachers, Accountant, Librarians) are created exclusively by the <strong>School Admin</strong>. Self-registration is disabled.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
