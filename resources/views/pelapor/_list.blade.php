<x-section-header :title="$title" :subtitle="$subtitle">
    <a href="{{ url()->current() }}" class="btn-ghost rounded-lg px-3 py-2 text-xs font-semibold"><x-icon name="refresh" :size="14" />Muat ulang</a>
</x-section-header>

@if ($tickets->isEmpty())
    <x-empty-state :message="$emptyTitle" :hint="$emptyHint" :icon="$emptyIcon" />
@else
    <div class="mb-3 flex items-center gap-2 text-[11px] text-slate-500">
        <span class="inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>{{ $tickets->count() }} tiket ditampilkan
    </div>
    <div class="grid gap-3 xl:grid-cols-2">
        @foreach ($tickets as $ticket)
            <x-ticket-card :ticket="$ticket" />
        @endforeach
    </div>
@endif
