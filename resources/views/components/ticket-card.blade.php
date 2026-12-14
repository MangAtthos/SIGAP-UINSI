@props(['ticket', 'showReporter' => false])

@use('App\Support\Formats')

@php
    $technician = $ticket->technician ? $ticket->technician->name : 'Belum ditangani';
    $overdue = $ticket->isSlaOverdue();
@endphp

<article class="surface glass-hover flex flex-col p-4">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1">
            <div class="mb-2 flex flex-wrap items-center gap-1.5">
                <x-status-badge :status="$ticket->status->value" />
                <x-priority-badge :priority="$ticket->priority->value" />
                <x-category-badge :category="$ticket->category->value" />
                @if ($overdue)
                    <x-overdue-badge />
                @endif
            </div>
            <h3 class="truncate text-[0.95rem] font-bold leading-snug text-slate-900">{{ $ticket->title }}</h3>
            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $ticket->description }}</p>
        </div>
        <span class="shrink-0 rounded-md border border-slate-200 bg-slate-50 px-2 py-1 font-mono text-[10px] text-slate-500">#{{ $ticket->id }}</span>
    </div>

    <div class="mt-3 grid grid-cols-1 gap-x-4 gap-y-1.5 text-[11px] sm:grid-cols-2">
        <x-ticket-meta icon="pin" :value="$ticket->location" />
        <x-ticket-meta icon="wrench" :value="$technician" />
        @if ($showReporter && $ticket->reporter)
            <x-ticket-meta icon="user" :value="'Pelapor: '.$ticket->reporter->name" />
        @endif
        <x-ticket-meta icon="clock" :value="'SLA '.Formats::dateTime($ticket->sla_deadline)" :tone="$overdue ? 'text-rose-700' : 'text-slate-600'" />
    </div>

    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 pt-3">
        <span class="font-mono text-[10px] text-slate-600">{{ Formats::dateTime($ticket->created_at) }} · v{{ $ticket->version }}</span>
        <div class="flex items-center gap-2">
            <button type="button" data-open-ticket="{{ $ticket->id }}" class="btn-ghost rounded-lg px-3 py-1.5 text-[11px] font-semibold">Detail <x-icon name="arrowRight" :size="13" /></button>
            {{ $slot }}
        </div>
    </div>
</article>
