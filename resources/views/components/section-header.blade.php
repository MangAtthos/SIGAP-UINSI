@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-4 flex flex-wrap items-end justify-between gap-3']) }}>
    <div>
        <h2 class="text-base font-bold tracking-tight text-slate-900">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-0.5 text-xs text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
