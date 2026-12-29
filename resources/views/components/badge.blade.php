@props(['type' => 'slate'])
@php
    $map = [
        'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        'danger' => 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300',
        'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
        'info' => 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300',
        'brand' => 'bg-brand-100 text-brand-800 dark:bg-brand-950/60 dark:text-brand-300',
        'slate' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . ($map[$type] ?? $map['slate'])]) }}>
    {{ $slot }}
</span>
