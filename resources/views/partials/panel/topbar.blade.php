{{--
    Header panel Admin/Guru (sama di semua halaman panel).
    $crumb       : teks halaman aktif
    $crumbAlpine : (opsional) ekspresi Alpine untuk x-text, dipakai Dashboard yang punya tab
    $back        : (opsional) URL tombol kembali;  $backLabel : label tombol (bawaan "Kembali")
    shrink-0 penting: tanpa itu header ikut menyusut saat isi halaman panjang.
--}}
@php
    $backLabel = $backLabel ?? 'Kembali';
    $roleLabel = Auth::user()->role === 'admin' ? 'Administrator' : 'Guru';
@endphp
<header class="no-print sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur-sm md:px-8">
    <div class="flex min-w-0 items-center gap-3">
        @if(!empty($back))
            <a href="{{ $back }}" aria-label="{{ $backLabel }}" title="{{ $backLabel }}"
               class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span class="hidden sm:inline">{{ $backLabel }}</span>
            </a>
        @endif
        <h1 class="min-w-0 truncate text-xs font-bold uppercase tracking-wider text-slate-500">
            {{ $roleLabel }} / <span class="text-slate-900" @if(!empty($crumbAlpine)) x-text="{!! $crumbAlpine !!}" @endif>{{ $crumb ?? '' }}</span>
        </h1>
    </div>
    <div class="flex shrink-0 items-center gap-2">
        <span class="hidden truncate text-xs font-semibold text-slate-600 sm:inline">Halo, {{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0 md:hidden">
            @csrf
            <button type="submit" aria-label="Keluar akun" title="Keluar akun" class="rounded-lg p-2 text-red-600 hover:bg-red-50">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">logout</span>
            </button>
        </form>
    </div>
</header>
