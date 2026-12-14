@props(['priority' => 'LOW'])

@php
    $classes = [
        'LOW' => 'badge-low',
        'MEDIUM' => 'badge-medium',
        'HIGH' => 'badge-high',
        'URGENT' => 'badge-urgent',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.($classes[$priority] ?? '')]) }}>{{ $priority }}</span>
