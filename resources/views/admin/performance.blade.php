@extends('layouts.app')

@section('title', 'Kinerja Teknisi — SIGAP UINSI Samarinda')

@use('App\Support\Formats')

@section('content')
    <x-section-header title="Rekap per teknisi" subtitle="Jumlah tiket dan daftar tiket yang dikerjakan tiap teknisi." />

    @if ($rows->isEmpty())
        <x-empty-state message="Belum ada teknisi" hint="Tambahkan akun teknisi terlebih dahulu." />
    @else
        <div class="grid gap-4 xl:grid-cols-2">
            @foreach ($rows as $row)
                @php($tech = $row['technician'])
                <div class="surface p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-sky-400/15 text-sm font-bold text-sky-700">{{ Formats::initials($tech->name) }}</span>
                            <div>
                                <p class="font-bold text-slate-900">{{ $tech->name }}</p>
                                <p class="text-xs text-slate-500">{{ $tech->email }}</p>
                            </div>
                        </div>
                        <x-role-badge :role="$tech->role->value" />
                    </div>

                    <div class="mt-4 grid grid-cols-4 gap-2 text-center">
                        @foreach ([
                            ['Total', $row['total_handled'], 'text-slate-800'],
                            ['Selesai', $row['resolved'], 'text-emerald-700'],
                            ['Proses', $row['in_progress'], 'text-amber-700'],
                            ['SLA Tepat', $row['sla_met'], 'text-sky-700'],
                        ] as [$label, $value, $color])
                            <div class="rounded-xl border border-slate-200 bg-slate-50 py-2">
                                <p class="text-lg font-bold {{ $color }}">{{ $value }}</p>
                                <p class="text-[10px] uppercase tracking-wider text-slate-500">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-4 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">Tiket Dikerjakan</p>
                    @if ($row['all_tickets']->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada tiket.</p>
                    @else
                        <div class="max-h-44 space-y-1.5 overflow-y-auto pr-1">
                            @foreach ($row['all_tickets'] as $ticket)
                                <button type="button" data-open-ticket="{{ $ticket->id }}" class="flex w-full items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-left text-xs transition hover:border-emerald-400/40">
                                    <span class="truncate text-slate-800">#{{ $ticket->id }} {{ $ticket->title }}</span>
                                    <x-status-badge :status="$ticket->status->value" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
@endsection
