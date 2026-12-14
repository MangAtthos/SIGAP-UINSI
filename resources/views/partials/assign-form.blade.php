<div id="assignAlert"></div>

<p class="mb-3 text-sm text-slate-600">Pilih teknisi untuk menangani tiket ini. Tiket akan berubah menjadi IN_PROGRESS.</p>

<form data-ajax method="POST" action="{{ route('tickets.status', $ticket) }}">
    @csrf
    @method('PATCH')
    <input type="hidden" name="new_status" value="IN_PROGRESS">
    <input type="hidden" name="version" value="{{ $ticket->version }}">

    <select id="assignSelect" name="technician_id" class="input-glass w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-900">
        <option value="">— Pilih teknisi —</option>
        @foreach ($rows as $row)
            <option value="{{ $row['technician']->id }}">{{ $row['technician']->name }} ({{ $row['in_progress_count'] }} aktif)</option>
        @endforeach
    </select>

    <button type="submit" id="confirmAssign" class="btn-primary mt-4 w-full rounded-xl px-4 py-2.5 text-sm font-bold">Assign Sekarang</button>
</form>
