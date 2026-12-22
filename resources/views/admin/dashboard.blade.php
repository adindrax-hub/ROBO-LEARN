<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBOLEARN | Admin IoT & Document Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-app.css') }}?v={{ is_file(public_path('css/robolearn-app.css')) ? filemtime(public_path('css/robolearn-app.css')) : 0 }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex h-screen overflow-hidden" x-data="{ currentTab: 'robot' }">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between">
        <div>
            <div class="h-16 flex items-center px-6 border-b border-slate-100 gap-2">
                <span class="material-symbols-outlined text-blue-600">precision_manufacturing</span>
                <span class="font-bold text-sm tracking-widest text-slate-900">ROBO<span class="text-blue-600">LEARN</span></span>
            </div>
            <nav class="p-4 space-y-1">
                <!-- MENU KELOLA ROBOT -->
                <button @click="currentTab = 'robot'" 
                    :class="currentTab === 'robot' ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium'"
                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs transition text-left">
                    <span class="material-symbols-outlined text-base">dashboard</span> Kelola Robot
                </button>

                <!-- MENU KELOLA DOKUMEN -->
                <button @click="currentTab = 'dokumen'" 
                    :class="currentTab === 'dokumen' ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium'"
                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs transition text-left">
                    <span class="material-symbols-outlined text-base">folder_open</span> Kelola Dokumen
                </button>

                @if(Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition">
                    <span class="material-symbols-outlined text-base">group</span> Kelola Pengguna
                </a>
                @endif
                <a href="{{ route('materi.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition">
                    <span class="material-symbols-outlined text-base">menu_book</span> Lihat Materi (tampilan siswa)
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl font-medium text-xs transition mt-4">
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
        <!-- HEADER -->
        <header class="h-16 bg-white/90 backdrop-blur-sm border-b border-slate-200 flex items-center justify-between gap-3 px-4 md:px-8 sticky top-0 z-30">
            <h1 class="min-w-0 truncate text-xs font-bold uppercase tracking-wider text-slate-500">
                Administrator / <span class="text-slate-900" x-text="currentTab === 'robot' ? 'Dashboard Kelola Robot' : 'Dashboard Kelola Dokumen'"></span>
            </h1>
            <span class="hidden sm:inline text-xs font-semibold text-slate-600 truncate">Halo, {{ Auth::user()->name ?? 'Admin Lab' }}</span>
            <form method="POST" action="{{ route('logout') }}" class="md:hidden shrink-0">
                @csrf
                <button type="submit" aria-label="Keluar akun" title="Keluar akun" class="p-2 rounded-lg text-red-600 hover:bg-red-50">
                    <span class="material-symbols-outlined text-xl">logout</span>
                </button>
            </form>
        </header>

        <!-- MENU MOBILE (sidebar disembunyikan di layar kecil) -->
        <nav class="md:hidden bg-white border-b border-slate-200 px-3 py-2 flex items-center gap-2 overflow-x-auto whitespace-nowrap text-xs font-semibold" aria-label="Menu utama">
            <button type="button" @click="currentTab = 'robot'" :class="currentTab === 'robot' ? 'bg-blue-50 text-blue-600' : 'text-slate-600'" class="px-3 py-2 rounded-lg">Robot</button>
            <button type="button" @click="currentTab = 'dokumen'" :class="currentTab === 'dokumen' ? 'bg-blue-50 text-blue-600' : 'text-slate-600'" class="px-3 py-2 rounded-lg">Dokumen</button>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-lg text-slate-600">Pengguna</a>
            @endif
            <a href="{{ route('materi.index') }}" class="px-3 py-2 rounded-lg text-slate-600">Materi</a>
            <a href="{{ route('simulasi') }}" class="px-3 py-2 rounded-lg text-slate-600">Simulasi</a>
        </nav>

        <main class="p-4 md:p-8 space-y-8">
            <!-- Peringatan Global -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">error</span>
                    {{ session('error') }}
                </div>
            @endif

            <!-- ============================================== -->
            <!-- TAB 1: HALAMAN KELOLA UNIT ROBOT               -->
            <!-- ============================================== -->
            <div x-show="currentTab === 'robot'" class="space-y-6">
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
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Mode Kendali</p>
                            <h3 class="text-xl font-bold text-blue-600 mt-2">WebSocket ke ESP32</h3>
                        </div>
                        <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                            <span class="material-symbols-outlined">hub</span>
                        </div>
                    </div>
                </div>

                <!-- FORM & TABLE CRUD ROBOT -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- FORM CREATE ROBOT -->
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

                    <!-- TABLE READ ROBOT -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">table_view</span> Daftar Perangkat Terdaftar
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase">
                                        <th class="py-3 px-4">Nama Unit</th>
                                        <th class="py-3 px-4">Serial Number</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4">Daya</th>
                                        <th class="py-3 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @forelse($robots ?? [] as $robot)
                                        <tr>
                                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $robot->name }}</td>
                                            <td class="py-3.5 px-4 text-slate-500 font-mono">{{ $robot->serial_number }}</td>
                                            <td class="py-3.5 px-4">
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $robot->status == 'Connected' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                                                    {{ $robot->status }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-slate-600">{{ $robot->battery_or_power }} Watt</td>
                                            <td class="py-3.5 px-4 text-center">
                                                <form action="{{ route('robots.destroy', $robot->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus perangkat ini?')" class="text-red-500 hover:text-red-700 font-semibold transition">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-slate-400 italic">Belum ada perangkat robot yang ditambahkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================== -->
            <!-- TAB 2: HALAMAN KELOLA MULTI-FILE DOKUMEN       -->
            <!-- ============================================== -->
            <div x-show="currentTab === 'dokumen'" class="space-y-6" style="display: none;">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- FORM UPLOAD MULTI-FILE -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                        <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">upload_file</span> Unggah Dokumen Baru
                        </h3>
                        
                        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Judul Dokumen</label>
                                <input type="text" name="title" required class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500" placeholder="Contoh: Modul Robotika Dasar">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Deskripsi (Opsional)</label>
                                <textarea name="description" rows="2" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 outline-none focus:border-blue-500" placeholder="Keterangan singkat materi..."></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Pilih Berkas</label>
                                <p class="text-[11px] text-slate-400 mb-2 font-mono">Format: PDF, DOC, XLS, PPT, ZIP, JPG, PNG (Max: 10MB)</p>
                                <input type="file" name="file_upload" required 
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.png,.jpg,.jpeg,.txt,.csv"
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer focus:outline-none">
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold uppercase text-xs transition mt-2">
                                Simpan & Unggah Dokumen
                            </button>
                        </form>
                    </div>

                    <!-- TABLE DAFTAR DOKUMEN -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-base">folder_shared</span> Daftar Dokumen Materi & Praktik
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase">
                                        <th class="py-3 px-4 w-12 text-center">Tipe</th>
                                        <th class="py-3 px-4">Informasi File</th>
                                        <th class="py-3 px-4 text-center">Ukuran</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @forelse($dokumens ?? [] as $item)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-3 px-4 text-center">
                                                <span class="material-symbols-outlined text-blue-500 text-2xl">
                                                    {{ $item->file_icon ?? 'insert_drive_file' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4">
                                                <p class="font-bold text-slate-900">{{ $item->title }}</p>
                                                <p class="text-[11px] text-slate-500 font-mono mt-0.5" title="{{ $item->file_name }}">
                                                    {{ Str::limit($item->file_name, 35) }}
                                                </p>
                                            </td>
                                            <td class="py-3 px-4 text-center font-mono text-slate-500 text-[11px]">
                                                {{ $item->formatted_size ?? '0 KB' }}
                                            </td>
                                            <td class="py-3 px-4 text-right space-x-1 whitespace-nowrap">
                                                <!-- DIPERBAIKI: Menggunakan $item->id dengan benar tanpa dobel -->
                                                <a href="{{ route('dokumen.download', $item->id) }}" title="Unduh" aria-label="Unduh {{ $item->title }}" class="inline-flex items-center justify-center p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition" title="Unduh File">
                                                    <span class="material-symbols-outlined text-sm">download</span>
                                                </a>

                                                <form action="{{ route('dokumen.destroy', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus dokumen ini secara permanen?')" class="inline-flex items-center justify-center p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition" title="Hapus File">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-slate-400 italic">Belum ada dokumen / materi yang diunggah.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            @if(isset($dokumens) && $dokumens->hasPages())
                                <div class="mt-4 pt-4 border-t border-slate-100">
                                    {{ $dokumens->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
        </main>
    </div>

    <!-- Alpine.js CDN untuk interaksi Tab Switcher -->
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
</body>
</html>