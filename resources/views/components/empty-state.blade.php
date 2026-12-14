@props(['message', 'hint' => 'Belum ada data untuk ditampilkan.', 'icon' => 'inbox'])

<div {{ $attributes->merge(['class' => 'surface flex flex-col items-center px-6 py-14 text-center']) }}>
    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600"><x-icon :name="$icon" :size="22" /></div>
    <p class="text-sm font-semibold text-slate-800">{{ $message }}</p>
    <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">{{ $hint }}</p>
</div>
