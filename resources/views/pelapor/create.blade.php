@extends('layouts.app')

@section('title', 'Buat Aduan — SIGAP UINSI Samarinda')

@section('content')
    <x-section-header title="Formulir laporan" subtitle="Sertakan detail lokasi dan bukti foto agar penanganan lebih cepat.">
        <span class="badge badge-open"><x-icon name="shield" :size="12" />Data aman</span>
    </x-section-header>

    <div class="grid gap-5 lg:grid-cols-[1.6fr_1fr]">
        <form id="createTicketForm" method="POST" action="{{ route('pelapor.store') }}" enctype="multipart/form-data" class="surface p-5" novalidate>
            @csrf

            @if ($errors->any())
                <div id="createAlert" class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-700">
                    <p class="font-semibold">Periksa kembali laporan Anda.</p>
                    <ul class="mt-1 list-disc pl-5 text-xs">
                        @foreach (array_unique($errors->all()) as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div id="createAlert" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Judul Laporan</span>
                    <input id="ticketTitle" name="title" value="{{ old('title') }}" required maxlength="150" placeholder="Contoh: AC ruang kelas tidak dingin" class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm">
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Lokasi</span>
                    <input id="ticketLocation" name="location" value="{{ old('location') }}" required maxlength="100" placeholder="Gedung B - Ruang B-203" class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm">
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Kategori</span>
                    <select id="ticketCategory" name="category" required class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="GEDUNG" @selected(old('category') === 'GEDUNG')>Gedung — fasilitas</option>
                        <option value="IT" @selected(old('category') === 'IT')>IT — jaringan/SIAKAD</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Prioritas</span>
                    <select id="ticketPriority" name="priority" required class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm">
                        <option value="LOW" @selected(old('priority') === 'LOW')>LOW — 48 jam</option>
                        <option value="MEDIUM" @selected(old('priority', 'MEDIUM') === 'MEDIUM')>MEDIUM — 24 jam</option>
                        <option value="HIGH" @selected(old('priority') === 'HIGH')>HIGH — 12 jam</option>
                        <option value="URGENT" @selected(old('priority') === 'URGENT')>URGENT — 4 jam</option>
                    </select>
                </label>
            </div>

            <div class="mt-4">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Deskripsi</span>
                    <textarea id="ticketDescription" name="description" required maxlength="5000" rows="5" placeholder="Jelaskan detail kerusakan atau kendala. Sertakan NIM jika berkaitan dengan SIAKAD." class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
                    <span class="mt-1 block text-[11px] text-slate-500">Tulis kronologi singkat, dampak, dan apakah sudah pernah dilaporkan.</span>
                </label>
            </div>

            <div class="mt-4">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Foto / screenshot bukti</span>
                    <input id="ticketAttachment" name="attachment" type="file" accept="image/jpeg,image/png" class="input-glass w-full rounded-xl px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-emerald-500/15 file:px-3 file:py-1.5 file:text-[11px] file:font-semibold file:text-emerald-700">
                    <span class="mt-1 block text-[11px] text-slate-500">Opsional · JPG/PNG · maksimal 2 MB.</span>
                </label>

                <p id="ticketAttachmentError" class="mt-2 hidden text-[11px] font-medium text-rose-600" role="alert"></p>

                <div id="ticketAttachmentPreviewWrap" class="mt-3 hidden" aria-live="polite">
                    <span class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-600">Pratinjau foto</span>
                    <a id="ticketAttachmentPreviewLink" href="#" target="_blank" rel="noopener" class="block">
                        <img id="ticketAttachmentPreview" alt="Pratinjau foto bukti yang dipilih" class="max-h-64 w-full rounded-xl border border-slate-200 bg-slate-50 object-contain">
                    </a>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <p class="min-w-0 flex-1">
                            <span id="ticketAttachmentName" class="block truncate text-xs font-semibold text-slate-800"></span>
                            <span id="ticketAttachmentMeta" class="block text-[11px] text-slate-500"></span>
                        </p>
                        <button id="ticketAttachmentRemove" type="button" class="btn-ghost rounded-lg px-3 py-1.5 text-[11px] font-semibold">Hapus foto</button>
                    </div>
                    <span class="mt-1 block text-[11px] text-slate-500">Periksa foto di atas sebelum mengirim laporan. Klik foto untuk memperbesar.</span>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-200 pt-4">
                <button type="submit" class="btn-primary rounded-xl px-4 py-2.5 text-xs font-bold"><x-icon name="send" :size="14" />Kirim Laporan</button>
                <button type="reset" class="btn-ghost rounded-xl px-4 py-2.5 text-xs font-semibold">Reset</button>
            </div>
        </form>

        <aside class="space-y-3">
            @foreach ([
                ['clock', 'emerald', 'SLA otomatis', 'Batas waktu dihitung dari prioritas: URGENT 4 jam, HIGH 12 jam, MEDIUM 24 jam, LOW 48 jam.'],
                ['refresh', 'sky', 'Alur tiket', 'OPEN → IN_PROGRESS → RESOLVED. Semua perubahan status tercatat pada audit trail.'],
                ['paperclip', 'amber', 'Bukti foto', 'Lampirkan foto atau screenshot agar teknisi memahami kendala lebih cepat.'],
            ] as [$icon, $tone, $title, $text])
                <div class="surface-flat flex items-start gap-3 p-4">
                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border {{ ['emerald' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-700', 'sky' => 'border-sky-500/20 bg-sky-500/10 text-sky-700', 'amber' => 'border-amber-500/20 bg-amber-500/10 text-amber-700'][$tone] }}">
                        <x-icon :name="$icon" :size="15" />
                    </span>
                    <div>
                        <p class="text-xs font-bold text-slate-900">{{ $title }}</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </aside>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/ticket-attachment-preview.js') }}" defer></script>
@endpush
