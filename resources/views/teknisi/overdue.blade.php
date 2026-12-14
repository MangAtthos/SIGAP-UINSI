@extends('layouts.app')

@section('title', 'SLA Overdue — SIGAP UINSI Samarinda')

@section('content')
    <x-section-header title="Melewati batas waktu" subtitle="Tiket yang sudah melewati batas waktu SLA.">
        <a href="{{ url()->current() }}" class="btn-ghost rounded-lg px-3 py-2 text-xs font-semibold"><x-icon name="refresh" :size="14" />Muat ulang</a>
    </x-section-header>

    @if ($tickets->isNotEmpty())
        <div class="mb-4 flex items-start gap-2.5 rounded-xl border border-rose-500/25 bg-rose-500/[0.06] px-4 py-3 text-xs text-rose-700">
            <x-icon name="alert" class="mt-0.5 shrink-0" :size="15" />
            <p>Ada <span class="font-bold">{{ $tickets->count() }} tiket</span> melewati SLA. Prioritaskan penanganannya.</p>
        </div>
    @endif

    @if ($tickets->isEmpty())
        <x-empty-state message="Tidak ada tiket" hint="Belum ada tiket pada kategori ini." icon="inbox" />
    @else
        @include('teknisi._grid', ['tickets' => $tickets])
    @endif
@endsection
