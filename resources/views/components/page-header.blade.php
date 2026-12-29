@props(['title', 'subtitle' => null])
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-200/80 dark:border-slate-800">
    <div>
        <h1 class="font-serif-title text-xl sm:text-2xl font-bold text-[#0c2340] dark:text-white">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
