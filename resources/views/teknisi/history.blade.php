@extends('layouts.app')

@section('title', 'Riwayat Diperbaiki — SIGAP UINSI Samarinda')

@section('content')
    <x-section-header title="Sudah diselesaikan" subtitle="Tiket RESOLVED yang pernah Anda tangani.">
        <a href="{{ url()->current() }}" class="btn-ghost rounded-lg px-3 py-2 text-xs font-semibold"><x-icon name="refresh" :size="14" />Muat ulang</a>
    </x-section-header>

    @if ($tickets->isEmpty())
        <x-empty-state message="Tidak ada tiket" hint="Belum ada tiket yang Anda selesaikan." icon="checkCircle" />
    @else
        @include('teknisi._grid', ['tickets' => $tickets])
    @endif
@endsection
