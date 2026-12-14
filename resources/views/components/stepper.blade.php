@props(['status' => 'OPEN'])

@php
    $order = ['OPEN', 'IN_PROGRESS', 'RESOLVED'];
    $currentIndex = array_search($status, $order, true);
    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
@endphp

<div {{ $attributes->merge(['class' => 'stepper mb-2']) }}>
    @foreach ($order as $index => $step)
        @if ($index > 0)
            <div class="stepper-line {{ $index <= $currentIndex ? 'done' : '' }}"></div>
        @endif
        <div class="stepper-dot {{ $index < $currentIndex ? 'done' : ($index === $currentIndex ? 'current' : '') }}">
            @if ($index < $currentIndex)
                <x-icon name="check" :size="13" />
            @else
                {{ $index + 1 }}
            @endif
        </div>
    @endforeach
</div>
<div class="mb-6 flex justify-between text-[10px] font-semibold uppercase tracking-wider text-slate-500">
    <span>Open</span><span>In Progress</span><span>Resolved</span>
</div>
