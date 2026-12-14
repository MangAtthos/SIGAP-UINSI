@extends('layouts.app')

@section('title', 'Semua Laporan — SIGAP UINSI Samarinda')

@use('App\Support\Formats')

@section('content')
    <x-section-header title="Daftar seluruh tiket" subtitle="Seluruh tiket fasilitas dan IT, termasuk aksi assign teknisi.">
        <form method="GET" action="{{ route('admin.tickets') }}" class="flex items-center gap-2">
            <select id="adminStatusFilter" name="status" class="input-glass rounded-xl px-3 py-2 text-xs text-slate-900">
                <option value="">Semua Status</option>
                <option value="OPEN" @selected($statusFilter === 'OPEN')>OPEN</option>
                <option value="IN_PROGRESS" @selected($statusFilter === 'IN_PROGRESS')>IN_PROGRESS</option>
                <option value="RESOLVED" @selected($statusFilter === 'RESOLVED')>RESOLVED</option>
            </select>
            <button id="refreshAdminTickets" type="submit" class="btn-ghost rounded-lg px-2.5 py-2" aria-label="Muat ulang"><x-icon name="refresh" :size="14" /></button>
        </form>
    </x-section-header>

    @if ($tickets->isEmpty())
        <x-empty-state message="Tidak ada tiket" hint="Coba ubah filter status." />
    @else
        <div class="table-shell">
            <div class="overflow-x-auto">
                <table>
                    <thead class="border-b border-slate-200 bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Tiket</th>
                            <th class="px-4 py-3 font-semibold">Pelapor</th>
                            <th class="px-4 py-3 font-semibold">Teknisi</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">SLA</th>
                            <th class="px-4 py-3 font-semibold">Versi</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($tickets as $ticket)
                            <tr class="align-top transition hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">#{{ $ticket->id }} — {{ $ticket->title }}</p>
                                    <p class="mt-1 flex flex-wrap gap-1">
                                        <x-priority-badge :priority="$ticket->priority->value" />
                                        <x-category-badge :category="$ticket->category->value" />
                                        @if ($ticket->isSlaOverdue())
                                            <x-overdue-badge />
                                        @endif
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $ticket->reporter?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $ticket->technician?->name ?? '—' }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$ticket->status->value" /></td>
                                <td class="px-4 py-3 text-slate-600">{{ Formats::dateTime($ticket->sla_deadline) }}</td>
                                <td class="px-4 py-3"><span class="badge badge-cat">v{{ $ticket->version }}</span></td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" data-open-ticket="{{ $ticket->id }}" class="rounded-lg border border-emerald-400/30 bg-emerald-400/10 px-3 py-1.5 font-semibold text-emerald-700 hover:bg-emerald-400/20">Detail</button>
                                        @if ($ticket->status->value === 'OPEN')
                                            <button type="button" data-assign-ticket="{{ $ticket->id }}" data-version="{{ $ticket->version }}" class="rounded-lg border border-amber-400/30 bg-amber-400/10 px-3 py-1.5 font-semibold text-amber-800 hover:bg-amber-400/20">Assign</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
