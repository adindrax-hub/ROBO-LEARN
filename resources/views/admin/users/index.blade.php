<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBOLEARN | Kelola Pengguna</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            body * { visibility: hidden; }
            #credential-box, #credential-box * { visibility: visible; }
            #credential-box { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-app.css') }}?v={{ is_file(public_path('css/robolearn-app.css')) ? filemtime(public_path('css/robolearn-app.css')) : 0 }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between">
        <div>
            <div class="h-16 flex items-center px-6 border-b border-slate-100 gap-2">
                <span class="material-symbols-outlined text-blue-600">precision_manufacturing</span>
                <span class="font-bold text-sm tracking-widest text-slate-900">ROBO<span class="text-blue-600">LEARN</span></span>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition">
                    <span class="material-symbols-outlined text-base">dashboard</span> Kelola Robot &amp; Dokumen
                </a>
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-2.5 bg-blue-50 text-blue-600 rounded-xl font-semibold text-xs transition">
                    <span class="material-symbols-outlined text-base">group</span> Kelola Pengguna
                </a>
                <a href="{{ route('materi.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition">
                    <span class="material-symbols-outlined text-base">menu_book</span> Lihat Materi (tampilan siswa)
                </a>
                <a href="{{ route('simulasi') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition">
                    <span class="material-symbols-outlined text-base">smart_toy</span> Ruang Simulasi
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 rounded-xl font-semibold text-xs transition">
                    <span class="material-symbols-outlined text-base">logout</span> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col h-full overflow-y-auto">
        <header class="h-16 bg-white/90 backdrop-blur-sm border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-30 no-print gap-3">
            <h1 class="min-w-0 truncate text-xs font-bold uppercase tracking-wider text-slate-500">
                Administrator / <span class="text-slate-900">Kelola Pengguna</span>
            </h1>
            <span class="hidden sm:inline text-xs font-semibold text-slate-600 truncate">Halo, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="md:hidden shrink-0">
                @csrf
                <button type="submit" aria-label="Keluar akun" title="Keluar akun" class="p-2 rounded-lg text-red-600 hover:bg-red-50">
                    <span class="material-symbols-outlined text-xl">logout</span>
                </button>
            </form>
        </header>

        <!-- MENU MOBILE -->
        <nav class="md:hidden no-print bg-white border-b border-slate-200 px-3 py-2 flex items-center gap-2 overflow-x-auto whitespace-nowrap text-xs font-semibold" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-slate-600">Robot &amp; Dokumen</a>
            <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-lg bg-blue-50 text-blue-600">Pengguna</a>
            <a href="{{ route('materi.index') }}" class="px-3 py-2 rounded-lg text-slate-600">Materi</a>
            <a href="{{ route('simulasi') }}" class="px-3 py-2 rounded-lg text-slate-600">Simulasi</a>
        </nav>

        <main class="p-4 md:p-8 space-y-6">
            @if(session('success'))
                <div class="no-print bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">check_circle</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="no-print bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">error</span> {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="no-print bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs shadow-sm">
                    <ul class="list-disc pl-4 space-y-0.5 font-semibold">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Kredensial yang baru dibuat: hanya tampil sekali --}}
            @if(session('credentials'))
                <div id="credential-box" class="bg-amber-50 border border-amber-300 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-3">
                        <p class="text-xs font-bold text-amber-800 uppercase flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">key</span>
                            Kredensial baru. Password hanya ditampilkan SEKALI, catat atau cetak sekarang.
                        </p>
                        <div class="flex gap-2 no-print">
                            <button type="button" onclick="copyCredentials()" class="bg-white border border-amber-300 text-amber-800 hover:bg-amber-100 text-[11px] font-bold px-3 py-1.5 rounded-lg flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">content_copy</span> <span id="copy-label">Salin</span>
                            </button>
                            <button type="button" onclick="window.print()" class="bg-white border border-amber-300 text-amber-800 hover:bg-amber-100 text-[11px] font-bold px-3 py-1.5 rounded-lg flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak
                            </button>
                        </div>
                    </div>
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-[11px] uppercase text-amber-700 border-b border-amber-200">
                                <th class="py-2 pr-4">Nama</th><th class="py-2 pr-4">Username</th><th class="py-2 pr-4">Peran</th><th class="py-2">Password</th>
                            </tr>
                        </thead>
                        <tbody id="credential-rows">
                            @foreach(session('credentials') as $cred)
                                <tr class="border-b border-amber-100" data-username="{{ $cred['username'] }}" data-password="{{ $cred['password'] }}">
                                    <td class="py-2 pr-4 font-semibold text-slate-800">{{ $cred['name'] }}</td>
                                    <td class="py-2 pr-4 font-mono">{{ $cred['username'] }}</td>
                                    <td class="py-2 pr-4 uppercase text-[11px] font-bold text-slate-500">{{ $cred['role'] }}</td>
                                    <td class="py-2 font-mono font-bold text-slate-900">{{ $cred['password'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if(session('import_skipped') && count(session('import_skipped')))
                <div class="no-print bg-slate-100 border border-slate-200 rounded-2xl p-4 text-xs text-slate-600">
                    <p class="font-bold uppercase text-[11px] mb-2">Baris yang dilewati</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach(session('import_skipped') as $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 no-print">
                <!-- FORM TAMBAH AKUN + IMPOR -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">person_add</span> Tambah Akun
                        </h3>
                        <form action="{{ route('users.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" required class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Username (untuk login)</label>
                                <input type="text" name="username" value="{{ old('username') }}" required maxlength="50" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500 font-mono" placeholder="mis. andi01">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Email (opsional)</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Peran</label>
                                <select name="role" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                                    <option value="siswa" @selected(old('role', 'siswa') === 'siswa')>Siswa</option>
                                    <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Password (kosongkan = acak)</label>
                                <input type="text" name="password" autocomplete="off" minlength="8" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500 font-mono">
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold uppercase text-xs transition">Buat Akun</button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">upload_file</span> Impor Siswa (CSV)
                        </h3>
                        <p class="text-[11px] text-slate-500 mb-3 leading-relaxed">
                            Kolom 1 = nama, kolom 2 = username. Pemisah koma atau titik koma. Maksimal 60 siswa per berkas; password dibuat acak.
                        </p>
                        <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <input type="file" name="csv_file" required accept=".csv,.txt" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white py-3 rounded-xl font-bold uppercase text-xs transition">Impor Akun</button>
                        </form>
                    </div>
                </div>

                <!-- DAFTAR PENGGUNA -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <h3 class="text-sm font-bold text-slate-800 uppercase flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">group</span> Daftar Pengguna
                        </h3>
                        <form method="GET" action="{{ route('users.index') }}" class="flex gap-2">
                            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama / username" class="text-xs border border-slate-200 rounded-xl px-3 py-2 outline-none focus:border-blue-500">
                            <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 rounded-xl" type="submit">Cari</button>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase">
                                    <th class="py-3 px-3">Pengguna</th>
                                    <th class="py-3 px-3">Peran</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($users as $item)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="py-3 px-3">
                                            <p class="font-bold text-slate-900">{{ $item->name }}</p>
                                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $item->username }}</p>
                                        </td>
                                        <td class="py-3 px-3">
                                            @if($item->is(Auth::user()))
                                                <span class="text-[11px] font-bold uppercase text-slate-500">{{ $item->role }} (Anda)</span>
                                            @else
                                                <form action="{{ route('users.role', $item) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="role" onchange="this.form.submit()" class="text-[11px] border border-slate-200 rounded-lg py-1 pl-2 pr-7">
                                                        @foreach(['admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $value => $label)
                                                            <option value="{{ $value }}" @selected($item->role === $value)>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-right whitespace-nowrap space-x-1">
                                            <form action="{{ route('users.reset', $item) }}" method="POST" class="inline" onsubmit="return confirm('Reset password {{ $item->username }}? Password lama tidak berlaku lagi.')">
                                                @csrf
                                                <button type="submit" title="Reset password" aria-label="Reset password {{ $item->username }}" class="inline-flex items-center justify-center p-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition">
                                                    <span class="material-symbols-outlined text-sm">lock_reset</span>
                                                </button>
                                            </form>
                                            @unless($item->is(Auth::user()))
                                                <form action="{{ route('users.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun {{ $item->username }} secara permanen?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus akun" aria-label="Hapus akun {{ $item->username }}" class="inline-flex items-center justify-center p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                    </button>
                                                </form>
                                            @endunless
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-8 text-center text-slate-400 italic">Tidak ada pengguna ditemukan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($users->hasPages())
                        <div class="mt-4 pt-4 border-t border-slate-100">{{ $users->links() }}</div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        // Salin "username<TAB>password" semua akun baru. Fallback untuk halaman http non-localhost.
        function copyCredentials() {
            const rows = document.querySelectorAll('#credential-rows tr');
            const text = Array.from(rows).map(r => `${r.dataset.username}\t${r.dataset.password}`).join('\n');
            const done = () => { document.getElementById('copy-label').innerText = 'Tersalin'; };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text, done));
            } else {
                fallbackCopy(text, done);
            }
        }
        function fallbackCopy(text, done) {
            const area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            try { document.execCommand('copy'); done(); } catch (e) { console.error('Gagal menyalin', e); }
            area.remove();
        }
    </script>
</body>
</html>
