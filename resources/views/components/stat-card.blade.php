@props(['label', 'value', 'icon' => 'activity', 'accent' => 'emerald'])

@php
    $palette = [
        'emerald' => 'text-emerald-700 border-emerald-500/20 bg-emerald-500/10',
        'sky' => 'text-sky-700 border-sky-500/20 bg-sky-500/10',
        'amber' => 'text-amber-700 border-amber-500/20 bg-amber-500/10',
        'rose' => 'text-rose-700 border-rose-500/20 bg-rose-500/10',
        'violet' => 'text-violet-700 border-violet-500/20 bg-violet-500/10',
    ];
    $tone = $palette[$accent] ?? $palette['emerald'];
@endphp

<div class="surface p-4">
    <div class="flex items-start justify-between gap-3">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
        <span class="flex h-8 w-8 items-center justify-center rounded-lg border {{ $tone }}"><x-icon :name="$icon" :size="15" /></span>
    </div>
    <p class="mt-3 font-mono text-[1.7rem] font-semibold leading-none text-slate-900">{{ $value }}</p>
</div>
