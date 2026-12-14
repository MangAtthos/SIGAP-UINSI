@extends('layouts.app')

@section('title', 'Akun Teknisi — SIGAP UINSI Samarinda')

@section('content')
    <x-section-header title="Daftar akun teknisi" subtitle="Admin hanya dapat menambah akun TEKNISI. Pelapor mendaftar mandiri." />

    <div class="grid gap-5 lg:grid-cols-3">
        <div id="technicianTableArea" class="lg:col-span-2">
            @if ($rows->isEmpty())
                <x-empty-state message="Belum ada teknisi" hint="Tambahkan akun teknisi melalui form di samping." />
            @else
                <div class="table-shell">
                    <div class="overflow-x-auto">
                        <table>
                            <thead class="border-b border-slate-200 bg-slate-100 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Teknisi</th>
                                    <th class="px-4 py-3 font-semibold">Ditangani</th>
                                    <th class="px-4 py-3 font-semibold">Selesai</th>
                                    <th class="px-4 py-3 font-semibold">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($rows as $row)
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-slate-900">{{ $row['technician']->name }}</p>
                                            <p class="text-slate-500">{{ $row['technician']->email }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-slate-700">{{ $row['total_handled'] }}</td>
                                        <td class="px-4 py-3 text-emerald-700">{{ $row['resolved_count'] }}</td>
                                        <td class="px-4 py-3 text-amber-700">{{ $row['in_progress_count'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <form id="addTechnicianForm" method="POST" action="{{ route('admin.technicians.store') }}" class="surface h-fit p-5" novalidate>
            @csrf
            <h3 class="mb-3 text-sm font-bold text-slate-900">Tambah Akun Teknisi</h3>

            @if ($errors->any())
                <div id="techFormAlert" class="mb-3 rounded-xl border border-rose-500/40 bg-rose-500/10 px-3 py-2 text-xs text-rose-700">
                    {{ implode(' ', array_unique($errors->all())) }}
                </div>
            @else
                <div id="techFormAlert" class="mb-3 hidden rounded-xl border px-3 py-2 text-xs"></div>
            @endif

            <label class="mb-3 block">
                <span class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-600">Nama</span>
                <input id="techName" name="name" value="{{ old('name') }}" required maxlength="100" class="input-glass w-full rounded-xl px-3 py-2 text-sm text-slate-900 placeholder-slate-500 outline-none" placeholder="Nama teknisi">
            </label>
            <label class="mb-3 block">
                <span class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-600">Email</span>
                <input id="techEmail" name="email" type="email" value="{{ old('email') }}" required class="input-glass w-full rounded-xl px-3 py-2 text-sm text-slate-900 placeholder-slate-500 outline-none" placeholder="teknisi@uinsi.ac.id">
            </label>
            <label class="mb-4 block">
                <span class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-600">Password</span>
                <input id="techPassword" name="password" type="password" required minlength="8" class="input-glass w-full rounded-xl px-3 py-2 text-sm text-slate-900 placeholder-slate-500 outline-none" placeholder="Minimal 8 karakter">
            </label>
            <button type="submit" class="btn-primary w-full rounded-xl px-4 py-2.5 text-sm font-bold">Tambah Teknisi</button>
        </form>
    </div>
@endsection
