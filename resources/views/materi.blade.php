<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBO-LEARN | Materi Praktikum</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-app.css') }}?v={{ is_file(public_path('css/robolearn-app.css')) ? filemtime(public_path('css/robolearn-app.css')) : 0 }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <header class="h-16 bg-white/90 backdrop-blur-sm border-b border-slate-200 flex items-center justify-between px-6 sticky top-0 z-30">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">precision_manufacturing</span>
            <span class="font-bold text-sm tracking-widest text-slate-900">ROBO<span class="text-blue-600">LEARN</span></span>
        </a>
        <nav class="flex items-center gap-2 text-xs font-bold">
            <a href="{{ route('simulasi') }}" class="px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">smart_toy</span> Simulasi
            </a>
            @if(in_array(Auth::user()->role ?? '', ['admin', 'guru']))
                <a href="{{ route('dashboard') }}" class="px-3.5 py-2.5 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">dashboard</span> Dashboard
                </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-600 border border-slate-200 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">logout</span> Keluar
                </button>
            </form>
        </nav>
    </header>

    <main class="max-w-5xl mx-auto p-6 md:p-10 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Materi Praktikum</h1>
                <p class="text-sm text-slate-500 mt-1">Modul ajar, skematik rangkaian, dan firmware yang diunggah guru.</p>
            </div>
            <form method="GET" action="{{ route('materi.index') }}" class="flex gap-2">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari materi…" class="text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500 w-56">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 rounded-xl">Cari</button>
            </form>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-base">error</span> {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($dokumens as $item)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex gap-4">
                    <span class="material-symbols-outlined text-blue-500 text-4xl shrink-0">{{ $item->file_icon }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900 text-sm">{{ $item->title }}</p>
                        @if($item->description)
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ Str::limit($item->description, 140) }}</p>
                        @endif
                        <p class="text-[11px] text-slate-400 font-mono mt-2 truncate" title="{{ $item->file_name }}">
                            {{ $item->file_name }} · {{ $item->formatted_size }} · {{ $item->created_at?->format('d/m/Y') }}
                        </p>
                    </div>
                    <a href="{{ route('dokumen.download', $item->id) }}" title="Unduh" class="self-center inline-flex items-center justify-center p-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl transition">
                        <span class="material-symbols-outlined text-base">download</span>
                    </a>
                </div>
            @empty
                <div class="md:col-span-2 bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-400 text-sm">
                    {{ $search !== '' ? 'Tidak ada materi yang cocok dengan pencarian.' : 'Belum ada materi yang diunggah.' }}
                </div>
            @endforelse
        </div>

        @if($dokumens->hasPages())
            <div>{{ $dokumens->links() }}</div>
        @endif
    </main>
</body>
</html>
