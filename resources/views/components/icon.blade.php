@props(['name' => 'ticket', 'size' => 20, 'class' => ''])

<svg class="{{ $class }}" width="{{ (int) $size }}" height="{{ (int) $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! config('icons.'.$name, config('icons.ticket')) !!}</svg>
