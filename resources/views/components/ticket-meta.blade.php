@props(['icon' => 'pin', 'value' => '', 'tone' => 'text-slate-600'])

<span {{ $attributes->merge(['class' => 'inline-flex min-w-0 items-center gap-1.5 '.$tone]) }}>
    <x-icon :name="$icon" class="shrink-0" :size="13" />
    <span class="truncate">{{ $value }}</span>
</span>
