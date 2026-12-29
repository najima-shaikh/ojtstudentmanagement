@props(['title', 'value', 'icon' => 'bar-chart-2', 'color' => 'brand', 'subtitle' => null])
@php
    $styles = [
        'brand'   => ['icon' => 'bg-blue-50 text-blue-900 dark:bg-blue-950/60 dark:text-blue-300', 'bar' => 'border-t-blue-900 dark:border-t-blue-400'],
        'emerald' => ['icon' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-300', 'bar' => 'border-t-emerald-500'],
        'amber'   => ['icon' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-300', 'bar' => 'border-t-amber-500'],
        'rose'    => ['icon' => 'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-300', 'bar' => 'border-t-rose-500'],
        'sky'     => ['icon' => 'bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-300', 'bar' => 'border-t-sky-500'],
        'violet'  => ['icon' => 'bg-violet-50 text-violet-600 dark:bg-violet-950/60 dark:text-violet-300', 'bar' => 'border-t-violet-500'],
    ];
    $st = $styles[$color] ?? $styles['brand'];
@endphp
<div class="sms-card border-t-4 {{ $st['bar'] }} p-5 flex items-start justify-between gap-4 hover:-translate-y-0.5 transition-all duration-200">
    <div class="min-w-0">
        <p class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">{{ $title }}</p>
        <p class="mt-2 text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $value }}</p>
        @if($subtitle)
            <p class="mt-1 text-xs font-medium text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="w-12 h-12 rounded-2xl {{ $st['icon'] }} flex items-center justify-center shrink-0 shadow-inner">
        <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    </div>
</div>
