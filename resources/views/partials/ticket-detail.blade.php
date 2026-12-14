@use('App\Support\Formats')
@use('Illuminate\Support\Facades\Storage')

@php
    $me = auth()->user();
    $status = $ticket->status->value;
    $overdue = $ticket->isSlaOverdue();
    $attachmentUrl = $ticket->attachment_path ? Storage::disk('public')->url($ticket->attachment_path) : null;
@endphp

<div id="detailAlert"></div>

<div class="mb-3 flex flex-wrap items-center gap-1.5">
    <x-status-badge :status="$status" />
    <x-priority-badge :priority="$ticket->priority->value" />
    <x-category-badge :category="$ticket->category->value" />
    @if ($overdue)
        <x-overdue-badge />
    @endif
    <span class="badge badge-cat">v{{ $ticket->version }}</span>
</div>

<p class="mb-4 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $ticket->description }}</p>

<div class="mb-5 grid grid-cols-1 gap-x-5 gap-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs sm:grid-cols-2">
    @foreach ([
        ['pin', 'Lokasi', $ticket->location, 'text-slate-800'],
        ['user', 'Pelapor', $ticket->reporter?->name ?? '-', 'text-slate-800'],
        ['wrench', 'Teknisi', $ticket->technician?->name ?? 'Belum ditangani', 'text-slate-800'],
        ['clock', 'SLA deadline', Formats::dateTime($ticket->sla_deadline), $overdue ? 'text-rose-700' : 'text-slate-800'],
        ['calendar', 'Dibuat', Formats::dateTime($ticket->created_at), 'text-slate-800'],
        ['refresh', 'Diperbarui', Formats::dateTime($ticket->updated_at), 'text-slate-800'],
    ] as [$icon, $label, $value, $tone])
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 shrink-0 text-slate-500"><x-icon :name="$icon" :size="14" /></span>
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                <p class="mt-0.5 truncate {{ $tone }}">{{ $value }}</p>
            </div>
        </div>
    @endforeach
</div>

@if ($attachmentUrl)
    <div class="mb-5">
        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">Foto Bukti</p>
        <a href="{{ $attachmentUrl }}" target="_blank" rel="noopener">
            <img src="{{ $attachmentUrl }}" alt="Foto bukti tiket" class="max-h-72 w-full rounded-2xl border border-slate-200 object-contain bg-slate-50">
        </a>
    </div>
@endif

<x-stepper :status="$status" />

<div id="detailActions" class="mb-6">
    @if ($me->isTechnician())
        @if ($status === 'OPEN')
            <form data-ajax method="POST" action="{{ route('tickets.status', $ticket) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="new_status" value="IN_PROGRESS">
                <input type="hidden" name="version" value="{{ $ticket->version }}">
                <button type="submit" class="btn-primary rounded-xl px-4 py-2.5 text-sm font-bold"><x-icon name="wrench" :size="15" />Ambil Tiket (In Progress)</button>
            </form>
        @elseif ($status === 'IN_PROGRESS' && $ticket->technician_id === $me->id)
            <form data-ajax method="POST" action="{{ route('tickets.status', $ticket) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="new_status" value="RESOLVED">
                <input type="hidden" name="version" value="{{ $ticket->version }}">
                <button type="submit" class="rounded-xl border border-emerald-400/40 bg-emerald-400/15 px-4 py-2.5 text-sm font-bold text-emerald-700 transition hover:bg-emerald-400/25"><x-icon name="checkCircle" :size="15" />Selesaikan Perbaikan (Resolved)</button>
            </form>
        @elseif ($status === 'IN_PROGRESS')
            <p class="flex items-center gap-2 text-sm text-amber-700"><x-icon name="clock" :size="15" />Tiket ini sedang ditangani oleh teknisi lain.</p>
        @else
            <p class="flex items-center gap-2 text-sm text-emerald-700"><x-icon name="checkCircle" :size="15" />Tiket sudah selesai ditangani.</p>
        @endif
    @elseif ($me->isAdmin())
        @if ($status === 'OPEN')
            <form data-ajax method="POST" action="{{ route('tickets.status', $ticket) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                @csrf
                @method('PATCH')
                <input type="hidden" name="new_status" value="IN_PROGRESS">
                <input type="hidden" name="version" value="{{ $ticket->version }}">
                <select id="assignTechnician" name="technician_id" class="input-glass w-full rounded-xl px-3 py-2.5 text-sm text-slate-900 sm:max-w-xs">
                    <option value="">— Pilih teknisi —</option>
                    @foreach ($technicians as $technician)
                        <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary rounded-xl px-4 py-2.5 text-sm font-bold"><x-icon name="users" :size="15" />Assign Teknisi</button>
            </form>
        @elseif ($status === 'IN_PROGRESS')
            <form data-ajax method="POST" action="{{ route('tickets.status', $ticket) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="new_status" value="RESOLVED">
                <input type="hidden" name="version" value="{{ $ticket->version }}">
                <button type="submit" class="rounded-xl border border-emerald-400/40 bg-emerald-400/15 px-4 py-2.5 text-sm font-bold text-emerald-700"><x-icon name="checkCircle" :size="15" />Tandai Selesai (Resolved)</button>
            </form>
        @else
            <p class="flex items-center gap-2 text-sm text-emerald-700"><x-icon name="checkCircle" :size="15" />Tiket sudah selesai.</p>
        @endif
    @endif
</div>

<div class="grid gap-5 lg:grid-cols-2">
    <div>
        <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-600">Audit Trail</p>
        @if ($ticket->logs->isEmpty())
            <p class="text-sm text-slate-500">Belum ada audit trail.</p>
        @else
            <div class="timeline">
                @foreach ($ticket->logs as $log)
                    <div class="timeline-item">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                            <x-status-badge :status="$log->new_status" />
                            <span>{{ Formats::dateTime($log->created_at) }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-800">{{ $log->note ?? '' }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">oleh {{ $log->actor?->name ?? '-' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-600">Komentar</p>

        @if ($ticket->comments->isEmpty())
            <p class="mb-3 text-sm text-slate-500">Belum ada komentar.</p>
        @else
            <div class="mb-3 max-h-64 space-y-2 overflow-y-auto pr-1">
                @foreach ($ticket->comments as $comment)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-400/15 text-[10px] font-bold text-emerald-700">{{ Formats::initials($comment->user?->name) }}</span>
                                <span class="text-sm font-semibold text-slate-800">{{ $comment->user?->name ?? 'Pengguna' }}</span>
                                @if ($comment->user)
                                    <x-role-badge :role="$comment->user->role->value" />
                                @endif
                            </div>
                            <span class="text-[11px] text-slate-500">{{ Formats::dateTime($comment->created_at) }}</span>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $comment->message }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <form id="commentForm" data-ajax method="POST" action="{{ route('tickets.comment', $ticket) }}" class="space-y-2">
            @csrf
            <textarea id="commentMessage" name="message" rows="2" required maxlength="2000" placeholder="Tulis pesan/komentar..." class="input-glass w-full rounded-xl px-3 py-2.5 text-sm text-slate-900 placeholder-slate-500 outline-none"></textarea>
            <button type="submit" class="btn-primary rounded-xl px-4 py-2 text-xs font-bold">Kirim Komentar</button>
        </form>
    </div>
</div>
