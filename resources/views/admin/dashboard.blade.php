<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBOLEARN | Admin IoT Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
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
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 bg-blue-50 text-blue-600 rounded-xl font-semibold text-xs">
                    <span class="material-symbols-outlined text-base">dashboard</span> Dashboard
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-xl font-medium text-xs">
                    <span class="material-symbols-outlined text-base">home</span> Lihat Landing Page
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

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col h-full overflow-y-auto">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-30">
            <h1 class="text-xs font-bold uppercase tracking-wider text-slate-500">Administrator / <span class="text-slate-900">Dashboard Utama</span></h1>
            <span class="text-xs font-semibold text-slate-600">Halo, {{ Auth::user()->name ?? 'Admin' }}</span>
        </header>

        <main class="p-8 space-y-8">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- STATS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Total Perangkat</p>
                        <h3 class="text-3xl font-bold text-slate-900 mt-1">{{ $totalRobots ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                        <span class="material-symbols-outlined">memory</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Perangkat Terhubung</p>
                        <h3 class="text-3xl font-bold text-emerald-600 mt-1">{{ $connectedCount ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                        <span class="material-symbols-outlined">wifi</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Status Sistem</p>
                        <h3 class="text-xl font-bold text-blue-600 mt-2">WebSocket Aktif</h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                        <span class="material-symbols-outlined">hub</span>
                    </div>
                </div>
            </div>

            <!-- FORM & TABLE CRUD -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- FORM CREATE -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                    <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600 text-base">add_box</span> Tambah Unit Robot
                    </h3>
                    <form action="{{ route('robots.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Perangkat</label>
                            <input type="text" name="name" required class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Serial Number (MAC)</label>
                            <input type="text" name="serial_number" required class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Status Koneksi</label>
                            <select name="status" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                                <option value="Connected">Connected (Online)</option>
                                <option value="Disconnected">Disconnected (Offline)</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Daya / Watt</label>
                            <input type="number" name="battery_or_power" value="100" required class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold uppercase text-xs transition">
                            Simpan Perangkat
                        </button>
                    </form>
                </div>

                <!-- TABLE READ & DELETE -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600 text-base">table_view</span> Daftar Perangkat Terdaftar
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase">
                                    <th class="py-3 px-4">Nama Unit</th>
                                    <th class="py-3 px-4">Serial Number</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Daya</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse($robots as $robot)
                                    <tr>
                                        <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $robot->name }}</td>
                                        <td class="py-3.5 px-4 text-slate-500 font-mono">{{ $robot->serial_number }}</td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $robot->status == 'Connected' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                                                {{ $robot->status }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-600">{{ $robot->battery_or_power }} Watt</td>
                                        <td class="py-3.5 px-4 text-center">
                                            <form action="{{ route('robots.destroy', $robot->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus perangkat ini?')" class="text-red-500 hover:text-red-700 font-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-400">Belum ada perangkat robot yang ditambahkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>