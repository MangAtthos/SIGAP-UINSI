@extends('layouts.app')

@section('title', 'Daftar Tiket — SIGAP UINSI Samarinda')

@section('content')
    <x-section-header title="Antrean penanganan" subtitle="Antrean tiket OPEN dan tiket yang sedang IN_PROGRESS.">
        <a href="{{ url()->current() }}" class="btn-ghost rounded-lg px-3 py-2 text-xs font-semibold"><x-icon name="refresh" :size="14" />Muat ulang</a>
    </x-section-header>

    <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
        <x-stat-card label="Antrean OPEN" :value="$openCount" icon="inbox" accent="sky" />
        <x-stat-card label="Sedang ditangani" :value="$progressCount" icon="wrench" accent="amber" />
        <x-stat-card label="Total ditampilkan" :value="$tickets->count()" icon="list" accent="emerald" />
    </div>

    @if ($tickets->isEmpty())
        <x-empty-state message="Tidak ada tiket" hint="Belum ada tiket pada kategori ini." icon="inbox" />
    @else
        @include('teknisi._grid', ['tickets' => $tickets])
    @endif
@endsection
