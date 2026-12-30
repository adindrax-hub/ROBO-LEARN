<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>ROBO-LEARN | Materi Praktikum</title>
    @include('partials.head-icons')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-app.css') }}?v={{ is_file(public_path('css/robolearn-app.css')) ? filemtime(public_path('css/robolearn-app.css')) : 0 }}">
</head>
@php $isStaff = in_array(Auth::user()->role ?? '', ['admin', 'guru'], true); @endphp
<body class="bg-slate-50 text-slate-800 antialiased {{ $isStaff ? 'flex h-screen overflow-hidden' : 'min-h-screen' }}">

    {{-- Staf: sidebar & header yang sama dengan Dashboard. Siswa: header sederhana dengan tombol kembali ke Simulasi. --}}
    @if($isStaff)
        @include('partials.panel.sidebar', ['active' => 'materi'])
    @endif

    <div class="{{ $isStaff ? 'flex-1 min-w-0 flex flex-col h-full overflow-y-auto' : '' }}">
        @if($isStaff)
            @include('partials.panel.topbar', ['crumb' => 'Materi Praktikum (tampilan siswa)', 'back' => route('dashboard'), 'backLabel' => 'Kembali ke Dashboard'])
            @include('partials.panel.mobile-nav', ['active' => 'materi'])
        @else
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur-sm md:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="{{ route('simulasi') }}" aria-label="Kembali ke Simulasi" title="Kembali ke Simulasi"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-blue-300 hover:text-blue-600">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                        <span class="hidden sm:inline">Kembali ke Simulasi</span>
                    </a>
                    <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-2" aria-label="ROBO-LEARN, ke beranda">
                        <span class="material-symbols-outlined text-blue-600" aria-hidden="true">precision_manufacturing</span>
                        <span class="truncate text-sm font-bold tracking-widest text-slate-900">ROBO<span class="text-blue-600">LEARN</span></span>
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" aria-label="Keluar akun" title="Keluar akun"
                            class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-xs font-bold text-slate-600 hover:bg-red-50 hover:text-red-600">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">logout</span>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </header>
        @endif

        <main class="mx-auto w-full max-w-5xl space-y-6 p-4 md:p-10">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Materi Praktikum</h2>
                    <p class="mt-1 text-sm text-slate-500">Modul ajar, skematik rangkaian, dan firmware yang diunggah guru.</p>
                </div>
                <form method="GET" action="{{ route('materi.index') }}" class="flex gap-2">
                    <label for="q" class="sr-only">Cari materi</label>
                    <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Cari materi…" class="w-56 max-w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-blue-500">
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 text-xs font-bold text-white hover:bg-blue-700">Cari</button>
                </form>
            </div>

            @if(session('error'))
                <div class="flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">error</span> {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @forelse($dokumens as $item)
                    <div class="flex gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <span class="material-symbols-outlined shrink-0 text-4xl text-blue-500" aria-hidden="true">{{ $item->file_icon }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-900">{{ $item->title }}</p>
                            @if($item->description)
                                <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ Str::limit($item->description, 140) }}</p>
                            @endif
                            <p class="mt-2 truncate font-mono text-[11px] text-slate-400" title="{{ $item->file_name }}">
                                {{ $item->file_name }} · {{ $item->formatted_size }} · {{ $item->created_at?->format('d/m/Y') }}
                            </p>
                        </div>
                        <a href="{{ route('dokumen.download', $item->id) }}" title="Unduh" aria-label="Unduh {{ $item->title }}"
                           class="inline-flex items-center justify-center self-center rounded-xl bg-blue-50 p-2.5 text-blue-700 transition hover:bg-blue-100">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">download</span>
                        </a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-400 md:col-span-2">
                        {{ $search !== '' ? 'Tidak ada materi yang cocok dengan pencarian.' : 'Belum ada materi yang diunggah.' }}
                    </div>
                @endforelse
            </div>

            @if($dokumens->hasPages())
                <div>{{ $dokumens->links() }}</div>
            @endif
        </main>
    </div>
</body>
</html>
