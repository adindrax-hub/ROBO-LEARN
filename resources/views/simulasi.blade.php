<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBO-LEARN | Ruang Simulasi & Panduan Praktik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .arm-smooth {
            transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-public.css') }}?v={{ is_file(public_path('css/robolearn-public.css')) ? filemtime(public_path('css/robolearn-public.css')) : 0 }}">
</head>
<body class="text-slate-800 antialiased h-screen flex flex-col overflow-hidden">

    <!-- HEADER UTAMA -->
    <header class="bg-white border-b border-slate-200 px-4 py-3 md:h-20 md:px-8 md:py-0 flex flex-wrap items-center justify-between gap-y-3 shrink-0 shadow-sm z-10">
        <!-- Kiri: Logo & Navigasi Kembali ke Beranda -->
        <div class="flex items-center gap-3 md:gap-4 min-w-0">
            <a href="{{ url('/') }}" class="w-10 h-10 bg-slate-100 hover:bg-slate-200 rounded-xl flex items-center justify-center text-slate-600 transition" title="Kembali ke Beranda" aria-label="Kembali ke Beranda">
                <span class="material-symbols-outlined text-xl">arrow_back</span>
            </a>
            <div>
                <h1 class="font-extrabold tracking-wider text-slate-900 text-base md:text-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600 text-xl">precision_manufacturing</span> ROBO<span class="text-blue-600">-LEARN</span>
                </h1>
                <p class="hidden sm:block text-[11px] text-slate-500 font-medium">Media Belajar Praktik Lengan Robotik SMK</p>
            </div>
        </div>
        
        <!-- Kanan: Kontrol IP, Dashboard (Admin/Guru), & Status Autentikasi -->
        <div class="contents md:flex md:items-center md:gap-3">
            <!-- Box IP & Sambungkan WebSocket -->
            <div class="order-3 w-full md:order-none md:w-auto flex items-center gap-2 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                <div class="flex items-center gap-2 px-2 shrink-0">
                    <span id="conn-dot" class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                    <span id="conn-text" class="text-xs font-semibold text-slate-600">Terputus</span>
                </div>
                <input type="text" id="ip-address" value="192.168.1.100" class="text-xs font-mono border border-slate-200 rounded-lg px-2 md:px-3 py-2 min-w-0 flex-1 md:flex-none md:w-28 outline-none focus:border-blue-500 text-center" inputmode="decimal" autocomplete="off" aria-label="Alamat IP ESP32">
                <button onclick="toggleConnection()" id="btn-connect" class="shrink-0 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-2 rounded-lg flex items-center gap-1.5 transition shadow-md shadow-blue-600/20">
                    <span class="material-symbols-outlined text-sm">link</span> Sambungkan
                </button>
            </div>

            <div class="order-2 md:order-none flex items-center gap-2 md:gap-3">
            @auth
                <!-- Tombol Materi Praktikum -->
                <a href="{{ route('materi.index') }}" aria-label="Materi praktikum" title="Materi praktikum" class="bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-blue-200 flex items-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-sm">folder_open</span> <span class="hidden sm:inline">Materi</span>
                </a>

                <!-- Tombol Kembali ke Dashboard (Khusus Admin/Guru) -->
                @if(in_array(Auth::user()->role ?? '', ['admin', 'guru']))
                    <a href="{{ route('dashboard') }}" aria-label="Dashboard" title="Dashboard" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-indigo-200 flex items-center gap-1.5 transition">
                        <span class="material-symbols-outlined text-sm">dashboard</span> <span class="hidden sm:inline">Dashboard</span>
                    </a>
                @endif

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 text-xs font-bold px-3.5 py-2.5 rounded-xl border border-slate-200 flex items-center gap-1.5 transition" title="Keluar Akun" aria-label="Keluar akun">
                        <span class="material-symbols-outlined text-sm">logout</span> <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            @else
                <!-- Tombol Login (Jika Belum Login) -->
                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition flex items-center gap-1.5 shadow-md shadow-blue-600/20">
                    <span class="material-symbols-outlined text-sm">login</span> Masuk / Login
                </a>
            @endauth
            </div>
        </div>
    </header>

    <!-- NAVIGATION TABS -->
    <div class="px-4 py-3 md:px-8 md:py-4 shrink-0">
        <div class="flex items-center bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm max-w-4xl mx-auto">
            <button onclick="switchTab('manual')" id="tab-btn-manual" class="flex-1 flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2 py-2.5 sm:py-3 rounded-xl text-[11px] sm:text-xs font-bold text-center leading-tight transition-all bg-blue-50 text-blue-700">
                <span class="material-symbols-outlined text-base">gamepad</span> Gerakkan Robot (Manual)
            </button>
            <button onclick="switchTab('coding')" id="tab-btn-coding" class="flex-1 flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2 py-2.5 sm:py-3 rounded-xl text-[11px] sm:text-xs font-bold text-center leading-tight transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                <span class="material-symbols-outlined text-base">extension</span> Belajar Coding (Blockly)
            </button>
            <button onclick="switchTab('panduan')" id="tab-btn-panduan" class="flex-1 flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2 py-2.5 sm:py-3 rounded-xl text-[11px] sm:text-xs font-bold text-center leading-tight transition-all text-slate-500 hover:text-slate-800 hover:bg-slate-50">
                <span class="material-symbols-outlined text-base">menu_book</span> Panduan Praktik
            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 overflow-y-auto px-4 md:px-8 pb-12">
        <div class="max-w-7xl mx-auto">

            <!-- TAB 1: GERAKKAN ROBOT (MANUAL) -->
            <div id="tab-manual" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- KOLOM KIRI (Visualisasi SVG Kinematik & Perekam Makro) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between text-xs font-bold text-slate-700">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-600">visibility</span> Gambar Gerakan Lengan Robot
                            </span>
                            <span class="text-[11px] text-slate-400 font-mono">KINEMATIKA REAL-TIME</span>
                        </div>
                        
                        <div class="bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9IiNlMmU4ZjAiLz48L3N2Zz4=')] h-[340px] flex items-center justify-center relative overflow-hidden">
                            <svg width="400" height="320" viewBox="0 0 400 320" class="overflow-visible">
                                <rect x="130" y="270" width="140" height="20" rx="10" fill="#1e293b" />
                                <circle cx="150" cy="280" r="4" fill="#64748b" />
                                <circle cx="250" cy="280" r="4" fill="#64748b" />
                                
                                <g id="arm-base" transform="translate(200, 270)" class="arm-smooth">
                                    <rect x="-20" y="-20" width="40" height="20" rx="4" fill="#334155" />
                                    
                                    <g id="arm-shoulder" transform="translate(0, -10)" class="arm-smooth">
                                        <rect x="-12" y="-90" width="24" height="100" rx="12" fill="#1e293b" />
                                        <circle cx="0" cy="-75" r="4" fill="#64748b" />
                                        <circle cx="0" cy="-25" r="4" fill="#64748b" />
                                        <circle cx="0" cy="0" r="14" fill="#0f172a" stroke="#cbd5e1" stroke-width="3" />
                                        
                                        <g id="arm-elbow" transform="translate(0, -90)" class="arm-smooth">
                                            <rect x="-8" y="-80" width="16" height="90" rx="8" fill="#2563eb" />
                                            <circle cx="0" cy="0" r="11" fill="#0f172a" stroke="#93c5fd" stroke-width="2" />
                                            
                                            <g id="arm-gripper" transform="translate(0, -80)" class="arm-smooth">
                                                <circle cx="0" cy="0" r="7" fill="#0284c7" />
                                                <rect x="-10" y="-12" width="20" height="8" rx="2" fill="#0369a1" />
                                                <path id="claw-left" d="M -8 -12 Q -18 -28 -8 -40 Q -3 -30 -4 -12 Z" fill="#2563eb" class="arm-smooth" />
                                                <path id="claw-right" d="M 8 -12 Q 18 -28 8 -40 Q 3 -30 4 -12 Z" fill="#2563eb" class="arm-smooth" />
                                                <circle cx="0" cy="-30" r="5" fill="#10b981" class="animate-ping opacity-75" />
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- Perekam Makro -->
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-700 mb-6">
                            <span class="material-symbols-outlined text-pink-500">sensors</span> Perekam Langkah Gerakan (Latihan Makro)
                        </div>
                        <div class="grid grid-cols-3 gap-4 mb-4">
                            <button onclick="saveStep()" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold py-3 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
                                <span class="material-symbols-outlined text-base text-blue-600">add_circle</span> Simpan Langkah
                            </button>
                            <button onclick="playSteps()" class="bg-emerald-100 hover:bg-emerald-200 border border-emerald-200 text-emerald-800 text-xs font-bold py-3 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
                                <span class="material-symbols-outlined text-base">play_arrow</span> Mulai Putar
                            </button>
                            <button onclick="clearSteps()" class="bg-red-50 hover:bg-red-100 border border-red-200 text-red-600 text-xs font-bold py-3 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
                                <span class="material-symbols-outlined text-base">delete</span> Hapus Semua
                            </button>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 text-xs font-medium text-slate-600">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" id="loop-check" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                Ulangi terus-menerus (Loop)
                            </label>
                            <div class="flex items-center gap-2">
                                <span>Jeda Waktu:</span>
                                <select id="speed-select" class="border border-slate-200 rounded-lg text-xs py-1.5 px-2 outline-none focus:border-blue-500">
                                    <option value="1000">Normal (1.0 detik)</option>
                                    <option value="500">Cepat (0.5 detik)</option>
                                    <option value="2000">Lambat (2.0 detik)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="step-container" class="mt-4 bg-slate-50 border border-dashed border-slate-300 rounded-xl p-4 text-center">
                            <p id="empty-msg" class="text-[11px] text-slate-400 italic">Belum ada langkah yang disimpan. Ayo geser slider di samping, lalu tekan tombol "Simpan Langkah" untuk merekam!</p>
                            <div id="step-list" class="flex flex-wrap gap-2 justify-center hidden"></div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (Preset & Slider Servo) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-700 mb-4">
                            <span class="material-symbols-outlined text-indigo-500">bookmark</span> Tombol Posisi Cepat (Preset)
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button onclick="setPreset(90, 90, 90, 48)" class="border border-slate-200 hover:border-blue-500 hover:text-blue-600 text-slate-600 text-xs font-semibold py-3 rounded-xl flex items-center justify-center gap-2 transition shadow-sm bg-white">
                                <span class="material-symbols-outlined text-sm">home</span> POSISI AWAL (Home)
                            </button>
                            <button onclick="setPreset(90, 30, 30, 10)" class="border border-slate-200 hover:border-blue-500 hover:text-blue-600 text-slate-600 text-xs font-semibold py-3 rounded-xl flex items-center justify-center gap-2 transition shadow-sm bg-white">
                                <span class="material-symbols-outlined text-sm">mode_night</span> ISTIRAHAT (Sleep)
                            </button>
                            <button onclick="setPreset(90, 120, 60, 90)" class="border border-slate-200 hover:border-blue-500 hover:text-blue-600 text-slate-600 text-xs font-semibold py-3 rounded-xl flex items-center justify-center gap-2 transition shadow-sm bg-white">
                                <span class="material-symbols-outlined text-sm">south</span> SIAP AMBIL (Pick)
                            </button>
                            <button onclick="setPreset(180, 80, 100, 20)" class="border border-slate-200 hover:border-blue-500 hover:text-blue-600 text-slate-600 text-xs font-semibold py-3 rounded-xl flex items-center justify-center gap-2 transition shadow-sm bg-white">
                                <span class="material-symbols-outlined text-sm">north</span> SIAP TARUH (Place)
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-700 mb-6">
                            <span class="material-symbols-outlined text-emerald-500">tune</span> Geser Pengatur Sudut Motor Servo
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-bold text-slate-700">Servo 0: Putar Kiri–Kanan (Base)</span>
                                    <span id="val-s0" class="text-[11px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">90°</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="adjustServo(0, -5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">-</button>
                                    <input type="range" id="slider-s0" min="0" max="180" value="90" oninput="updateServo(0, this.value)" class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                    <button onclick="adjustServo(0, 5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">+</button>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-bold text-slate-700">Servo 1: Lengan Bahu (Shoulder)</span>
                                    <span id="val-s1" class="text-[11px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">90°</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="adjustServo(1, -5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">-</button>
                                    <input type="range" id="slider-s1" min="0" max="180" value="90" oninput="updateServo(1, this.value)" class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                    <button onclick="adjustServo(1, 5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">+</button>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-bold text-slate-700">Servo 2: Lengan Siku (Elbow)</span>
                                    <span id="val-s2" class="text-[11px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">90°</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="adjustServo(2, -5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">-</button>
                                    <input type="range" id="slider-s2" min="0" max="180" value="90" oninput="updateServo(2, this.value)" class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                    <button onclick="adjustServo(2, 5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">+</button>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-bold text-slate-700">Servo 3: Capit Penjepit (Gripper)</span>
                                    <span id="val-s3" class="text-[11px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">48°</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="adjustServo(3, -5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">-</button>
                                    <input type="range" id="slider-s3" min="0" max="180" value="48" oninput="updateServo(3, this.value)" class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                    <button onclick="adjustServo(3, 5)" class="w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 font-bold">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: BELAJAR CODING (BLOCKLY) -->
            <div id="tab-coding" class="hidden h-[70vh] bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex">
                <div class="w-64 bg-slate-100 border-r border-slate-200 flex flex-col py-2">
                    <div class="px-4 py-2 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kategori Blok</div>
                    <button class="flex items-center gap-3 px-4 py-2.5 bg-slate-200/70 border-l-4 border-slate-500 text-slate-700 text-xs font-bold text-left">
                        <div class="w-3 h-3 rounded-full bg-slate-400"></div> Setup & Loop
                    </button>
                    <button class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-200/50 border-l-4 border-transparent text-slate-600 text-xs font-medium text-left transition">
                        <div class="w-3 h-3 rounded-full bg-emerald-500"></div> Gerakan Robot
                    </button>
                    <button class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-200/50 border-l-4 border-transparent text-slate-600 text-xs font-medium text-left transition">
                        <div class="w-3 h-3 rounded-full bg-cyan-500"></div> Sistem WiFi
                    </button>
                </div>
                <div class="flex-1 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9IiNlMmU4ZjAiLz48L3N2Zz4=')] relative">
                    <div class="absolute top-8 left-8">
                        <div class="bg-slate-600 rounded-lg p-4 w-72 shadow-md text-white font-mono text-xs border-b-4 border-slate-700">
                            <div class="flex items-center gap-2 mb-2 font-bold"><span class="material-symbols-outlined text-sm">settings</span> STRUKTUR PROGRAM ESP32</div>
                            <div class="bg-slate-500 rounded p-2 mb-2 ml-4">Setup (Jalankan Sekali)</div>
                            <div class="bg-slate-500 rounded p-2 ml-4">Loop (Jalankan Berulang)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PANDUAN PRAKTIK -->
            <div id="tab-panduan" class="hidden grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
                    <div class="flex items-center gap-2 text-sm font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">
                        <span class="material-symbols-outlined text-blue-600">help</span> Langkah Mudah Memulai Praktik
                    </div>
                    <div class="space-y-6 text-xs text-slate-600">
                        <p>1. Hubungkan ESP32 dengan kabel USB ke laptop Anda.</p>
                        <p>2. Pastikan alamat IP di atas sesuai dengan IP lokal ESP32 Anda.</p>
                        <p>3. Tekan <strong>Sambungkan</strong> untuk memulai komunikasi real-time.</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- LOGIKA JAVASCRIPT & AUTO TAB SWITCH VIA HASH -->
    <script>
        let servoState = [90, 90, 90, 48];
        let savedSteps = [];
        let isConnected = false;

        // ===== KONEKSI WEBSOCKET KE ESP32 =====
        const WS_PATH = '/ws';            // harus sama dengan firmware (AsyncWebSocket "/ws")
        const WS_SEND_INTERVAL_MS = 50;   // batasi kirim agar slider tidak membanjiri ESP32
        let socket = null;
        let sendTimer = null;
        let applyingRemote = false;

        window.addEventListener('DOMContentLoaded', () => {
            renderKinematicVisual();
            
            // CEK HASH URL UNTUK PINDAH TAB OTOMATIS (misal: /simulasi#panduan)
            if (window.location.hash === '#panduan') {
                switchTab('panduan');
            } else if (window.location.hash === '#coding') {
                switchTab('coding');
            }
        });

        const TAB_BASE = "flex-1 flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2 py-2.5 sm:py-3 rounded-xl text-[11px] sm:text-xs font-bold text-center leading-tight transition-all";
        const TAB_ACTIVE = TAB_BASE + " bg-blue-50 text-blue-700";
        const TAB_IDLE = TAB_BASE + " text-slate-500 hover:text-slate-800 hover:bg-slate-50";

        function switchTab(tabId) {
            document.getElementById('tab-manual').classList.add('hidden');
            document.getElementById('tab-coding').classList.add('hidden');
            document.getElementById('tab-panduan').classList.add('hidden');

            ['manual', 'coding', 'panduan'].forEach(id => {
                document.getElementById('tab-btn-' + id).className = TAB_IDLE;
            });

            document.getElementById('tab-' + tabId).classList.remove('hidden');
            document.getElementById('tab-btn-' + tabId).className = TAB_ACTIVE;
        }

        function updateServo(index, val) {
            val = parseInt(val);
            servoState[index] = val;
            document.getElementById(`val-s${index}`).innerText = val + '°';
            document.getElementById(`slider-s${index}`).value = val;
            renderKinematicVisual();
            queueSend();
        }

        function adjustServo(index, delta) {
            let newVal = Math.min(180, Math.max(0, servoState[index] + delta));
            updateServo(index, newVal);
        }

        function setPreset(s0, s1, s2, s3) {
            updateServo(0, s0);
            updateServo(1, s1);
            updateServo(2, s2);
            updateServo(3, s3);
        }

        function renderKinematicVisual() {
            const baseGroup = document.getElementById('arm-base');
            const shoulderGroup = document.getElementById('arm-shoulder');
            const elbowGroup = document.getElementById('arm-elbow');
            const clawLeft = document.getElementById('claw-left');
            const clawRight = document.getElementById('claw-right');

            const angleBase = (servoState[0] - 90) * 0.2;
            baseGroup.setAttribute('transform', `translate(200, 270) rotate(${angleBase})`);

            const angleShoulder = servoState[1] - 90;
            shoulderGroup.setAttribute('transform', `translate(0, -10) rotate(${angleShoulder})`);

            const angleElbow = servoState[2] - 90;
            elbowGroup.setAttribute('transform', `translate(0, -90) rotate(${angleElbow})`);

            const clawGap = (servoState[3] / 180) * 15;
            clawLeft.setAttribute('transform', `translate(${-clawGap}, 0)`);
            clawRight.setAttribute('transform', `translate(${clawGap}, 0)`);
        }

        function saveStep() {
            savedSteps.push([...servoState]);
            renderSteps();
        }

        function renderSteps() {
            const emptyMsg = document.getElementById('empty-msg');
            const list = document.getElementById('step-list');

            if (savedSteps.length > 0) {
                emptyMsg.classList.add('hidden');
                list.classList.remove('hidden');
                list.innerHTML = '';
                
                savedSteps.forEach((step, idx) => {
                    const badge = document.createElement('span');
                    badge.className = "bg-blue-100 text-blue-700 font-mono text-[11px] px-2.5 py-1 rounded-lg border border-blue-200 font-bold";
                    badge.innerText = `#${idx + 1}: [${step.join('°, ')}°]`;
                    list.appendChild(badge);
                });
            } else {
                emptyMsg.classList.remove('hidden');
                list.classList.add('hidden');
            }
        }

        function clearSteps() {
            savedSteps = [];
            renderSteps();
        }

        async function playSteps() {
            if (savedSteps.length === 0) return;
            const delay = parseInt(document.getElementById('speed-select').value);
            const isLoop = document.getElementById('loop-check').checked;

            do {
                for (let step of savedSteps) {
                    setPreset(step[0], step[1], step[2], step[3]);
                    await new Promise(r => setTimeout(r, delay));
                }
            } while (document.getElementById('loop-check').checked && savedSteps.length > 0);
        }

        function isValidHost(host) {
            return /^[a-zA-Z0-9.-]{1,253}(:\d{1,5})?$/.test(host);
        }

        function setConnectionUi(status, label) {
            const ui = {
                connected:    { dot: 'bg-emerald-500', text: 'text-emerald-600', btn: 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20', html: 'link_off|Putuskan' },
                connecting:   { dot: 'bg-amber-500',   text: 'text-amber-600',   btn: 'bg-slate-500 hover:bg-slate-600 shadow-slate-500/20',     html: 'close|Batal' },
                disconnected: { dot: 'bg-red-500',     text: 'text-slate-600',   btn: 'bg-blue-600 hover:bg-blue-700 shadow-blue-600/20',        html: 'link|Sambungkan' },
            }[status];
            const [icon, caption] = ui.html.split('|');
            document.getElementById('conn-dot').className = `w-2.5 h-2.5 rounded-full ${ui.dot} animate-pulse`;
            const text = document.getElementById('conn-text');
            text.className = `text-xs font-semibold ${ui.text}`;
            text.innerText = label;
            const btn = document.getElementById('btn-connect');
            btn.className = `${ui.btn} text-white text-xs font-bold px-3.5 py-2 rounded-lg flex items-center gap-1.5 transition shadow-md`;
            btn.innerHTML = `<span class="material-symbols-outlined text-sm">${icon}</span> ${caption}`;
        }

        // Kirim posisi servo ke ESP32 (digabung per 50 ms)
        function queueSend() {
            if (applyingRemote || !socket || socket.readyState !== WebSocket.OPEN || sendTimer) return;
            sendTimer = setTimeout(() => {
                sendTimer = null;
                if (socket && socket.readyState === WebSocket.OPEN) {
                    socket.send(JSON.stringify({ cmd: 'servo', s: servoState }));
                }
            }, WS_SEND_INTERVAL_MS);
        }

        function handleRobotMessage(raw) {
            let msg;
            try { msg = JSON.parse(raw); } catch (e) { console.warn('Pesan ESP32 bukan JSON:', raw); return; }

            // Saat tersambung, ikuti posisi servo robot agar robot tidak melompat
            if (msg.type === 'hello' && Array.isArray(msg.s) && msg.s.length === 4) {
                applyingRemote = true;
                try {
                    const a = msg.s.map(v => Math.min(180, Math.max(0, parseInt(v, 10) || 0)));
                    setPreset(a[0], a[1], a[2], a[3]);
                } finally { applyingRemote = false; }
            }
            if (typeof msg.rssi === 'number') {
                document.getElementById('conn-text').innerText = `Terhubung · ${msg.rssi} dBm`;
            }
        }

        function toggleConnection() {
            if (socket) { socket.close(1000, 'user'); return; }

            const host = document.getElementById('ip-address').value.trim();
            if (!isValidHost(host)) { setConnectionUi('disconnected', 'IP tidak valid'); return; }
            if (location.protocol === 'https:') {
                setConnectionUi('disconnected', 'Buka lewat http://');   // browser memblokir ws:// dari halaman https
                return;
            }

            setConnectionUi('connecting', 'Menghubungkan...');
            let ws, opened = false;
            try { ws = new WebSocket(`ws://${host}${WS_PATH}`); }
            catch (e) { console.error(e); setConnectionUi('disconnected', 'Gagal terhubung'); return; }
            socket = ws;

            const timeout = setTimeout(() => { if (ws.readyState === WebSocket.CONNECTING) ws.close(); }, 5000);
            ws.onopen = () => { opened = true; clearTimeout(timeout); isConnected = true; setConnectionUi('connected', 'Terhubung'); };
            ws.onmessage = (ev) => handleRobotMessage(ev.data);
            ws.onerror = () => console.error('WebSocket error ke', host);
            ws.onclose = () => {
                clearTimeout(timeout); clearTimeout(sendTimer); sendTimer = null;
                if (socket === ws) socket = null;
                isConnected = false;
                setConnectionUi('disconnected', opened ? 'Terputus' : 'Gagal terhubung');
            };
        }
    </script>
</body>
</html> 