@extends('layouts.app')

@section('title', 'Dashboard Admin — SIGAP UINSI Samarinda')

@use('App\Support\Formats')

@section('content')
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
        <x-stat-card label="Total tiket" :value="$stats['total']" icon="dashboard" />
        <x-stat-card label="Open" :value="$stats['open']" icon="inbox" accent="sky" />
        <x-stat-card label="In progress" :value="$stats['in_progress']" icon="wrench" accent="amber" />
        <x-stat-card label="Resolved" :value="$stats['resolved']" icon="checkCircle" />
        <x-stat-card label="SLA overdue" :value="$stats['sla_overdue']" icon="alert" accent="rose" />
    </div>

    <div class="mt-3 grid gap-3 sm:grid-cols-2">
        <x-stat-card label="Kategori gedung" :value="$stats['by_category']['GEDUNG']" icon="building" />
        <x-stat-card label="Kategori IT" :value="$stats['by_category']['IT']" icon="laptop" accent="sky" />
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="surface p-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Audit Trail Terbaru</h3>
                <span class="text-xs text-slate-500">{{ $recentLogs->count() }} entri</span>
            </div>
            <div class="max-h-80 space-y-2 overflow-y-auto pr-1">
                @if ($recentLogs->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada aktivitas.</p>
                @endif
                @foreach ($recentLogs as $log)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-600">
                            <x-status-badge :status="$log->new_status" />
                            <span>{{ Formats::dateTime($log->created_at) }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-800">Tiket #{{ $log->ticket_id }}{{ $log->ticket ? ' — '.$log->ticket->title : '' }}</p>
                        <p class="text-xs text-slate-500">{{ $log->actor?->name ?? '-' }} · {{ $log->note ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="surface p-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Tiket Terbaru</h3>
                <span class="text-xs text-slate-500">{{ $recentTickets->count() }} tiket</span>
            </div>
            <div class="space-y-2">
                @foreach ($recentTickets as $ticket)
                    <button type="button" data-open-ticket="{{ $ticket->id }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-left transition hover:border-emerald-400/40">
                        <div class="flex items-center justify-between gap-2">
                            <x-status-badge :status="$ticket->status->value" />
                            <span class="text-xs text-slate-500">#{{ $ticket->id }}</span>
                        </div>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-800">{{ $ticket->title }}</p>
                        <p class="text-xs text-slate-500">{{ $ticket->reporter?->name ?? '-' }}</p>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
@endsection
