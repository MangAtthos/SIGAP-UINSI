@props(['role' => 'PELAPOR'])

@php
    $map = [
        'ADMIN' => ['badge-admin', 'Admin'],
        'TEKNISI' => ['badge-tech', 'Teknisi'],
        'PELAPOR' => ['badge-reporter', 'Pelapor'],
    ];
    $entry = $map[$role] ?? ['badge-reporter', $role];
@endphp

<span {{ $attributes->merge(['class' => 'badge-role '.$entry[0]]) }}>{{ $entry[1] }}</span>
