@props(['status' => 'OPEN'])

@php
    $classes = [
        'OPEN' => 'badge-open',
        'IN_PROGRESS' => 'badge-progress',
        'RESOLVED' => 'badge-resolved',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.($classes[$status] ?? '')]) }}>{{ \App\Support\Formats::statusLabel($status) }}</span>
