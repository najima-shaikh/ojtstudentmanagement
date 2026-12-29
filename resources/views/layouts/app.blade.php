<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ dark: localStorage.getItem('sms_dark') === 'true', sidebarOpen: window.innerWidth >= 1024 }"
      :class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#FAF8F4] dark:bg-[#121010] text-[#1E1A1A] dark:text-stone-100">
@php
    $user = auth()->user();
    $user->loadMissing('roles');
    $role = $user->primaryRoleSlug();
    $unreadCount = \Illuminate\Support\Facades\Cache::remember('unread_notif_' . $user->id, 60, fn () =>
        \App\Models\SmsNotification::where('user_id', $user->id)->where('is_read', false)->count()
    );
    $isAdmin = in_array($role, ['super_admin', 'school_admin', 'principal']);
    $schoolName = \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner');
@endphp

<div class="flex min-h-screen">
    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen && window.innerWidth < 1024" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-xs lg:hidden" x-cloak></div>

    <!-- Heritage Ink Sidebar (Logo Theme) -->
    <aside :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-20'"
           class="fixed lg:sticky top-0 left-0 z-40 h-screen bg-[#171313] text-stone-200 border-r border-white/10 transition-all duration-200 flex flex-col shadow-xl">
        <!-- Brand -->
        <div class="h-16 px-4 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden group">
                <img src="{{ asset('images/school-logo.png') }}"
                     alt="{{ $schoolName }} Logo"
                     class="h-10 w-auto object-contain shrink-0 drop-shadow group-hover:scale-105 transition">
                <div x-show="sidebarOpen" class="truncate">
                    <div class="font-serif-title font-bold text-sm text-white truncate">{{ $schoolName }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-amber-300 font-semibold">Class 5th – 10th</div>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
            @include('layouts.partials.sidebar-links', ['role' => $role, 'isAdmin' => $isAdmin])
        </nav>

        <!-- Bottom Role & Website Shortcut -->
        <div class="p-3 border-t border-white/10 space-y-2 shrink-0" x-show="sidebarOpen">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs text-slate-300 hover:text-amber-300 transition">
                <span class="inline-flex items-center gap-2"><i data-lucide="globe" class="w-3.5 h-3.5"></i> School Website</span>
                <i data-lucide="external-link" class="w-3 h-3 opacity-60"></i>
            </a>
            <div class="px-3 py-1.5 text-[11px] text-slate-400 flex items-center justify-between">
                <span>Role</span>
                <span class="px-2 py-0.5 rounded-full bg-amber-400/15 text-amber-300 font-semibold">{{ $user->primaryRoleName() }}</span>
            </div>
        </div>
    </aside>

    <!-- Main Workspace Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Sticky Academic Topbar -->
        <header class="h-16 bg-white/95 dark:bg-[#171313]/95 backdrop-blur-md border-b border-stone-200 dark:border-stone-800 sticky top-0 z-20 px-4 lg:px-6 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-[#FAF8F4] dark:hover:bg-stone-800 text-stone-600 dark:text-stone-300 transition" title="Toggle Sidebar">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-stone-500 dark:text-stone-400 truncate">
                    <i data-lucide="compass" class="w-3.5 h-3.5 text-[#991B1B] dark:text-[#D99B26]"></i>
                    <span>@yield('breadcrumb', 'Dashboard')</span>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Quick Student Search -->
                @if($isAdmin || $role === 'teacher')
                <form action="{{ route('students.index') }}" method="GET" class="hidden md:block relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student name / UID..." class="pl-9 pr-3 py-1.5 w-56 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs focus:ring-[#0c2340] focus:border-[#0c2340] transition-all focus:w-64">
                </form>
                @endif

                <!-- Live Date Pill -->
                <span class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-amber-500"></i>
                    {{ now()->format('D, d M Y') }}
                </span>

                <!-- Language Switcher -->
                <form action="{{ route('locale.switch') }}" method="POST" class="inline-block">
                    @csrf
                    <select name="locale" onchange="this.form.submit()" class="text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 py-1.5 px-2.5 cursor-pointer">
                        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>EN</option>
                        <option value="hi" {{ app()->getLocale() === 'hi' ? 'selected' : '' }}>HI</option>
                        <option value="mr" {{ app()->getLocale() === 'mr' ? 'selected' : '' }}>MR</option>
                    </select>
                </form>

                <!-- Theme Toggle -->
                <button @click="dark = !dark; localStorage.setItem('sms_dark', dark)" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition" title="Toggle Theme">
                    <i data-lucide="moon" x-show="!dark" class="w-4 h-4"></i>
                    <i data-lucide="sun" x-show="dark" class="w-4 h-4 text-amber-400" x-cloak></i>
                </button>

                <!-- Notifications -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition" title="Notifications">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 w-4.5 h-4.5 min-w-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center animate-pulse">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                    @endif
                </a>

                <!-- User Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-amber-400 transition">
                        <div class="w-8 h-8 rounded-lg bg-[#991B1B] text-[#F5C55B] flex items-center justify-center font-bold text-xs shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-100 max-w-[120px] truncate">{{ $user->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $user->primaryRoleName() }}</div>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition x-cloak class="absolute right-0 mt-2 w-56 sms-card py-2 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                            <div class="text-xs font-bold truncate">{{ $user->name }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $user->email }}</div>
                        </div>
                        <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-slate-50 dark:hover:bg-slate-800">
                            <i data-lucide="user-cog" class="w-4 h-4 text-slate-400"></i> Profile &amp; Security
                        </a>
                        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium hover:bg-slate-50 dark:hover:bg-slate-800">
                            <i data-lucide="globe" class="w-4 h-4 text-slate-400"></i> Public School Website
                        </a>
                        <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-7 animate-fade-up">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-5 px-4 py-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm flex items-center justify-between gap-3 shadow-sm">
                    <span class="inline-flex items-center gap-2 font-medium"><i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i> {{ session('success') }}</span>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-900">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-5 px-4 py-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm flex items-center justify-between gap-3 shadow-sm">
                    <span class="inline-flex items-center gap-2 font-medium"><i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i> {{ session('error') }}</span>
                    <button @click="show = false" class="text-rose-600 hover:text-rose-900">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 px-4 py-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm shadow-sm">
                    <ul class="list-disc list-inside space-y-0.5 text-xs font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', () => {
    window.Swal?.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: @js(session('success')),
        showConfirmButton: false,
        timer: 3200,
        timerProgressBar: true,
    });
});
</script>
@endif

@stack('scripts')
</body>
</html>
