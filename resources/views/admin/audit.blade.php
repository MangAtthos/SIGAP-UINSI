@extends('layouts.app')

@section('title', 'Audit Trail — SIGAP UINSI Samarinda')

@use('App\Support\Formats')

@section('content')
    <x-section-header title="Riwayat perubahan status" subtitle="Seluruh perubahan status dan penugasan tiket beserta aktornya." />

    @if ($logs->isEmpty())
        <x-empty-state message="Belum ada audit trail" hint="Aktivitas perubahan tiket akan tercatat di sini." />
    @else
        <div class="table-shell">
            <div class="overflow-x-auto">
                <table>
                    <thead class="border-b border-slate-200 bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Waktu</th>
                            <th class="px-4 py-3 font-semibold">Tiket</th>
                            <th class="px-4 py-3 font-semibold">Aktor</th>
                            <th class="px-4 py-3 font-semibold">Perubahan</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($logs as $log)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ Formats::dateTime($log->created_at) }}</td>
                                <td class="px-4 py-3">
                                    <button type="button" data-open-ticket="{{ $log->ticket_id }}" class="text-left font-semibold text-emerald-700 hover:underline">#{{ $log->ticket_id }}{{ $log->ticket ? ' — '.$log->ticket->title : '' }}</button>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $log->actor?->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        @if ($log->old_status)
                                            <span class="text-slate-500">{{ $log->old_status }}</span>
                                            <span class="text-slate-500">→</span>
                                        @endif
                                        <x-status-badge :status="$log->new_status" />
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $log->note ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
