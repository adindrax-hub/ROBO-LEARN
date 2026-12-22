<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBO-LEARN | Eksplorasi IoT & Robotika Tanpa Hambatan Sintaks</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        /* 1. Animasi Latar Belakang Aliran Data Sinyal IoT */
        @keyframes waveStream {
            0% { background-position: 0 0; }
            100% { background-position: 60px 60px; }
        }
        @keyframes softPulseGlow {
            0%, 100% { opacity: 0.12; transform: scale(1); }
            50% { opacity: 0.25; transform: scale(1.05); }
        }
        @keyframes floatRobotArm {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }

        .animate-wave-stream {
            background-image: 
                radial-gradient(circle, #3b82f6 1px, transparent 1px),
                linear-gradient(to right, rgba(59, 130, 246, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(59, 130, 246, 0.04) 1px, transparent 1px);
            background-size: 30px 30px, 30px 30px, 30px 30px;
            animation: waveStream 18s linear infinite;
        }

        .animate-soft-glow { animation: softPulseGlow 6s ease-in-out infinite; }
        .animate-arm-float { animation: floatRobotArm 5s ease-in-out infinite; }

        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), shadow 0.25s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-public.css') }}?v={{ is_file(public_path('css/robolearn-public.css')) ? filemtime(public_path('css/robolearn-public.css')) : 0 }}">
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-600 selection:text-white relative overflow-x-hidden">

    <!-- LAYER BACKGROUND ANIMASI HARMONIS TEMA ROBOTIKA & IOT -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <!-- Grid Aliran Sinyal IoT Halus -->
        <div class="absolute inset-0 animate-wave-stream opacity-60"></div>

        <!-- Ambient Light Glow Halus (Biru & Indigo Soft) -->
        <div class="absolute -top-24 left-1/4 w-[420px] h-[420px] bg-blue-400/15 rounded-full blur-[100px] animate-soft-glow"></div>
        <div class="absolute top-1/2 -right-20 w-[450px] h-[450px] bg-indigo-400/15 rounded-full blur-[110px] animate-soft-glow" style="animation-delay: 3s;"></div>
    </div>

    <!-- NAVBAR UTAMA -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-blue-400/30 border-dashed transition-all duration-300">
        <div class="max-w-7xl mx-auto px-8 h-20 flex items-center justify-between">
            <!-- LOGO LENGAN ROBOT ORI -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md shadow-blue-600/30 group-hover:bg-blue-700 group-hover:scale-105 transition duration-300">
                    <span class="material-symbols-outlined text-2xl font-bold">precision_manufacturing</span>
                </div>
                <span class="font-extrabold tracking-wider text-slate-900 text-lg group-hover:text-blue-600 transition">ROBO-LEARN</span>
            </a>
            
            <!-- Menu Navigasi Tengah -->
            <nav class="hidden md:flex items-center gap-10 text-sm font-medium text-slate-500">
                <a href="#tentang" class="hover:text-blue-600 transition duration-300">Tentang</a>
                <a href="#cara-belajar" class="hover:text-blue-600 transition duration-300">Cara Belajar</a>
                <a href="#fitur" class="hover:text-blue-600 transition duration-300">Fitur</a>
            </nav>

            <!-- Tombol Navigasi Kanan -->
            <div class="flex items-center gap-3">
                @auth
                    @if(in_array(Auth::user()->role ?? '', ['admin', 'guru']))
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-md shadow-blue-600/20 transition duration-300 flex items-center gap-2">
                            Dashboard Admin <span class="material-symbols-outlined text-sm">dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('simulasi') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-md shadow-blue-600/20 transition duration-300 flex items-center gap-2">
                            Ruang Simulasi <span class="material-symbols-outlined text-sm">gamepad</span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 font-bold text-xs px-3.5 py-3 rounded-xl border border-slate-200 transition duration-300 flex items-center gap-1" title="Keluar Akun">
                            <span class="material-symbols-outlined text-sm">logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-6 py-3 rounded-xl shadow-md shadow-blue-600/25 transition duration-300 flex items-center gap-2 hover-lift">
                        Masuk Dashboard <span class="material-symbols-outlined text-sm">north_east</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="max-w-7xl mx-auto px-8 pt-12 pb-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10 border-b border-blue-400/30 border-dashed">
        <div class="lg:col-span-6 space-y-7">
            <div class="inline-flex items-center gap-2 text-blue-600 font-mono text-[11px] font-bold tracking-wider uppercase">
                <span class="w-2 h-2 rounded-sm bg-blue-600 animate-ping"></span>
                <span>■ RUANG EKSPLORASI UNTUK SMK TKJ / TJKT</span>
            </div>
            
            <h1 class="text-4xl lg:text-[56px] font-extrabold text-slate-900 tracking-tight leading-[1.1]">
                Eksplorasi IoT & Robotika Tanpa <span class="text-blue-600">Hambatan Sintaks.</span>
            </h1>
            
            <p class="text-base text-slate-600 leading-relaxed max-w-lg">
                Dari menyusun blok hingga menggerakkan robot. Pelajari logika pemrograman dan kendalikan lengan robot 4-axis lewat satu ruang belajar di browser.
            </p>
            
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <a href="{{ route('simulasi') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-6 py-3.5 rounded-xl shadow-lg shadow-blue-600/30 transition duration-300 flex items-center gap-2 hover-lift">
                    Mulai Simulasi <span class="material-symbols-outlined text-sm">north_east</span>
                </a>
                <a href="#cara-belajar" class="bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-bold text-xs px-6 py-3.5 rounded-xl shadow-sm transition duration-300 flex items-center gap-2 hover-lift">
                    Jelajahi Cara Belajar <span class="material-symbols-outlined text-sm">north_east</span>
                </a>
            </div>

            <div class="flex items-center gap-2 text-xs text-slate-500 pt-1 font-medium">
                <span class="material-symbols-outlined text-base text-slate-400">desktop_windows</span>
                <span>Tidak perlu memasang IDE untuk mencoba simulasi.</span>
            </div>
        </div>

        <!-- KARTU ILUSTRASI LENGAN ROBOT 4-AXIS -->
        <div class="lg:col-span-6">
            <div class="bg-[#EEF2FF] border border-indigo-100 rounded-3xl p-6 shadow-sm relative animate-arm-float">
                
                <div class="flex justify-between items-center mb-4">
                    <span class="font-mono text-[11px] font-bold text-slate-500 uppercase tracking-wider">LAB / LENGAN ROBOT 4-AXIS</span>
                    <span class="bg-white text-slate-500 border border-slate-200 font-mono text-[11px] font-bold px-2.5 py-1 rounded-md uppercase">ILUSTRASI</span>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-indigo-50 shadow-inner relative flex flex-col items-center justify-center min-h-[300px] overflow-hidden">
                    <div class="absolute inset-0 opacity-15 bg-[linear-gradient(to_right,#808080_1px,transparent_1px),linear-gradient(to_bottom,#808080_1px,transparent_1px)] bg-[size:24px_24px]"></div>
                    
                    <!-- SVG Lengan Robot 4-Axis -->
                    <div class="relative z-10 my-4 transform hover:scale-105 transition duration-500">
                        <svg width="240" height="200" viewBox="0 0 240 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Base -->
                            <rect x="70" y="150" width="100" height="20" rx="4" fill="#2563EB" stroke="#1E293B" stroke-width="3"/>
                            <!-- Shoulder Joint -->
                            <circle cx="120" cy="140" r="16" fill="#60A5FA" stroke="#1E293B" stroke-width="3"/>
                            <!-- Arm 1 -->
                            <path d="M120 140 L160 80" stroke="#2563EB" stroke-width="16" stroke-linecap="round"/>
                            <path d="M120 140 L160 80" stroke="#1E293B" stroke-width="3"/>
                            <!-- Elbow Joint -->
                            <circle cx="160" cy="80" r="14" fill="#A3E635" stroke="#1E293B" stroke-width="3"/>
                            <!-- Arm 2 -->
                            <path d="M160 80 L190 110" stroke="#2563EB" stroke-width="12" stroke-linecap="round"/>
                            <!-- Gripper -->
                            <path d="M185 105 L200 120 M195 100 L210 115" stroke="#1E293B" stroke-width="3" stroke-linecap="round"/>
                            <!-- Object Cube -->
                            <rect x="185" y="130" width="22" height="22" fill="#A3E635" stroke="#1E293B" stroke-width="2.5" rx="2"/>
                        </svg>

                        <!-- Labels Coordinate Points -->
                        <span class="absolute -bottom-2 left-6 bg-white border border-slate-200 text-slate-600 font-mono text-[11px] font-bold px-2 py-0.5 rounded shadow-sm">01 · Base</span>
                        <span class="absolute top-1/2 -left-6 bg-white border border-slate-200 text-slate-600 font-mono text-[11px] font-bold px-2 py-0.5 rounded shadow-sm">02 · Shoulder</span>
                        <span class="absolute top-2 left-1/2 bg-white border border-slate-200 text-slate-600 font-mono text-[11px] font-bold px-2 py-0.5 rounded shadow-sm">03 · Elbow</span>
                        <span class="absolute top-1/3 -right-6 bg-white border border-slate-200 text-slate-600 font-mono text-[11px] font-bold px-2 py-0.5 rounded shadow-sm">04 · Wrist</span>
                    </div>
                </div>

                <!-- Action Bar Bawah -->
                <div class="mt-4 bg-white rounded-xl p-3 border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <span class="bg-blue-600 text-white font-mono text-[11px] font-semibold px-4 py-2 rounded-lg shadow-sm">gerakkan base ke 90°</span>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-blue-600">arrow_forward</span>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Satu blok. Satu gerakan.</p>
                            <p class="text-[11px] text-slate-500">Logika jadi lebih mudah dipahami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 PILAR FITUR -->
    <section class="bg-white py-8 border-b border-blue-400/30 border-dashed relative z-10">
        <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    <span class="material-symbols-outlined text-xl">extension</span>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-slate-900">Susun logika</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pratinjau pemrograman visual berbasis blok</p>
                </div>
            </div>
            <div class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    <span class="material-symbols-outlined text-xl">open_in_full</span>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-slate-900">Eksplorasi gerak</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kenali lengan robot 4-axis</p>
                </div>
            </div>
            <div class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    <span class="material-symbols-outlined text-xl">repeat</span>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-slate-900">Latih & ulangi</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Bangun urutan gerakan makro</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION TENTANG / C++ VS VISUAL -->
    <section id="tentang" class="max-w-7xl mx-auto px-8 py-20 relative z-10">
        <div class="inline-flex items-center gap-2 text-blue-600 font-mono text-[11px] font-bold tracking-wider uppercase mb-3">
            <span>■ LEBIH SEDIKIT SINTAKS, LEBIH BANYAK EKSPLORASI</span>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-10">
            <div class="lg:col-span-7">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    Ide kreatif seharusnya tidak berhenti di titik koma.
                </h2>
            </div>
            <div class="lg:col-span-5">
                <p class="text-xs text-slate-500 leading-relaxed">
                    Saat baru belajar, aturan penulisan C++ bisa mengalihkan fokus. ROBO-LEARN membantu siswa memahami alur berpikir terlebih dahulu.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-slate-50 p-7 rounded-3xl border border-slate-200/80 space-y-4 hover:shadow-md transition">
                <div class="flex items-center justify-between text-xs font-bold text-slate-800">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-600 text-base">code</span>
                        <span>Berhadapan dengan sintaks</span>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400 font-semibold uppercase">ARDUINO IDE / C++</span>
                </div>
                
                <div class="bg-white p-5 rounded-2xl border border-slate-200 font-mono text-xs text-slate-700 space-y-1.5 shadow-inner">
                    <p><span class="text-purple-600 font-bold">void</span> <span class="text-blue-600 font-bold">loop</span>() {</p>
                    <p class="pl-4">servoBase.<span class="text-amber-600">write</span>(90);</p>
                    <p class="pl-4"><span class="text-amber-600">delay</span>(1000);</p>
                    <p>}</p>
                </div>
                
                <p class="text-xs text-slate-500">Kurung, deklarasi, dan tanda baca perlu tepat sebelum sebuah ide bisa dicoba.</p>
            </div>

            <div class="bg-[#EEF2FF] p-7 rounded-3xl border border-indigo-100 space-y-4 hover:shadow-md transition">
                <div class="flex items-center justify-between text-xs font-bold text-slate-900">
                    <div class="flex items-center gap-2 text-indigo-700">
                        <span class="material-symbols-outlined text-indigo-600 text-base">extension</span>
                        <span>Mulai dari logika visual</span>
                    </div>
                    <span class="font-mono text-[11px] text-indigo-400 font-semibold uppercase">ROBO-LEARN / BLOCKLY</span>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-indigo-50 space-y-2.5 shadow-sm">
                    <div class="bg-blue-600 text-white font-mono text-xs px-4 py-2.5 rounded-xl font-medium shadow-sm">gerakkan base ke 90°</div>
                    <div class="bg-[#B45309] text-white font-mono text-xs px-4 py-2.5 rounded-xl font-medium shadow-sm">tunggu 1 detik</div>
                </div>

                <p class="text-xs text-slate-500">Seret dan susun blok perintah. Fokus pada urutan, pengulangan, dan hubungan sebab-akibat.</p>
            </div>
        </div>
    </section>

    <!-- SECTION CARA BELAJAR / BLOCKLY WORKSPACE -->
    <section id="cara-belajar" class="max-w-7xl mx-auto px-8 py-16 relative z-10 border-t border-blue-400/30 border-dashed">
        <div class="inline-flex items-center gap-2 text-blue-600 font-mono text-[11px] font-bold tracking-wider uppercase mb-3">
            <span>■ KENALAN DENGAN BLOCKLY</span>
        </div>

        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">Susun bloknya. Pahami geraknya.</h2>
                <p class="text-xs text-slate-500 mt-2 max-w-xl">Perintah yang bisa dilihat, dipindahkan, dan dirangkai. Mulai dari satu gerakan sederhana, lalu jelajahi pola yang lebih kompleks.</p>
            </div>
            <span class="hidden md:flex items-center gap-1.5 bg-slate-100 border border-slate-200 text-slate-600 px-3 py-1.5 rounded-lg text-[11px] font-mono font-bold uppercase">
                <span class="material-symbols-outlined text-sm">center_focus_weak</span> PRATINJAU EDUKATIF
            </span>
        </div>

        <!-- Card Workspace Blockly -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm mb-8">
            <div class="bg-slate-50 px-6 py-3.5 border-b border-slate-200 flex justify-between items-center text-xs">
                <div class="flex items-center gap-2 font-bold text-slate-800">
                    <span class="material-symbols-outlined text-blue-600 text-base">widgets</span> Belajar Coding <span class="text-slate-400 font-normal">/ Contoh: urutan gerak dasar</span>
                </div>
                <span class="text-slate-400 font-mono text-[11px] uppercase font-semibold">CONTOH BLOK • TIDAK DIEKSEKUSI</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-3 bg-slate-50/50 p-6 border-r border-slate-200 space-y-4 text-xs font-semibold">
                    <p class="font-mono text-[11px] font-bold text-slate-400 uppercase tracking-wider">KATEGORI BLOK</p>
                    <div class="bg-blue-100/80 text-blue-700 px-3.5 py-2.5 rounded-xl cursor-pointer">■ Gerakan</div>
                    <div class="text-slate-600 px-3.5 py-2 hover:bg-slate-100 rounded-xl cursor-pointer">■ Logika</div>
                    <div class="text-slate-600 px-3.5 py-2 hover:bg-slate-100 rounded-xl cursor-pointer">■ Pengulangan</div>
                    <div class="pt-8 text-[11px] text-slate-400 font-normal leading-relaxed">
                        <span class="material-symbols-outlined text-sm block mb-1">near_me</span>
                        Pilih kategori, lalu seret blok ke area kerja.
                    </div>
                </div>

                <div class="lg:col-span-5 p-8 bg-slate-50/20 border-r border-slate-200 flex flex-col items-center justify-center space-y-2">
                    <span class="font-mono text-[11px] text-slate-400 uppercase tracking-wider mb-2">AREA KERJA / CONTOH URUTAN</span>
                    <div class="bg-purple-600 text-white font-mono text-xs px-5 py-2.5 rounded-xl shadow-sm w-full max-w-xs">ketika program dimulai</div>
                    <div class="bg-blue-600 text-white font-mono text-xs px-5 py-2.5 rounded-xl shadow-sm w-full max-w-xs">gerakkan base ke 90°</div>
                    <div class="bg-blue-600 text-white font-mono text-xs px-5 py-2.5 rounded-xl shadow-sm w-full max-w-xs">gerakkan shoulder ke 45°</div>
                    <div class="bg-[#B45309] text-white font-mono text-xs px-5 py-2.5 rounded-xl shadow-sm w-full max-w-xs">tunggu 1 detik</div>
                    <div class="bg-blue-600 text-white font-mono text-xs px-5 py-2.5 rounded-xl shadow-sm w-full max-w-xs">gerakkan base ke 0°</div>
                </div>

                <div class="lg:col-span-4 p-8 bg-[#EEF2FF]/40 space-y-6">
                    <h3 class="font-bold text-base text-slate-900">Apa arti blok ini?</h3>
                    <div class="space-y-4 text-xs">
                        <div>
                            <span class="font-mono text-blue-600 font-bold">01 · Tentukan posisi</span>
                            <p class="text-slate-500 mt-0.5">Base menuju 90°, lalu shoulder menuju 45°.</p>
                        </div>
                        <div>
                            <span class="font-mono text-blue-600 font-bold">02 · Beri jeda</span>
                            <p class="text-slate-500 mt-0.5">Tambahkan waktu tunggu di antara gerakan.</p>
                        </div>
                        <div>
                            <span class="font-mono text-blue-600 font-bold">03 · Ubah arah</span>
                            <p class="text-slate-500 mt-0.5">Arahkan base kembali ke posisi 0°.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-slate-50 px-6 py-2.5 border-t border-slate-200 text-[11px] text-slate-400 flex items-center gap-1.5 font-medium">
                <span class="material-symbols-outlined text-xs">info</span> Ilustrasi alur belajar, bukan koneksi atau eksekusi robot secara langsung.
            </div>
        </div>

        <!-- 2 Kartu Akses Bawah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('simulasi') }}" class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center justify-between hover:border-blue-300 hover:shadow-md transition group hover-lift">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">widgets</span>
                    </div>
                    <div>
                        <span class="font-mono text-[11px] font-bold text-blue-600 uppercase">MULAI DARI LOGIKA</span>
                        <h4 class="font-bold text-sm text-slate-900 group-hover:text-blue-600 transition">Belajar Coding</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Kenali struktur program ESP32 lewat pratinjau blok perintah.</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-blue-600">north_east</span>
            </a>

            <a href="{{ route('simulasi') }}" class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center justify-between hover:border-blue-300 hover:shadow-md transition group hover-lift">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">gamepad</span>
                    </div>
                    <div>
                        <span class="font-mono text-[11px] font-bold text-indigo-600 uppercase">LANJUT KE PRAKTIK</span>
                        <h4 class="font-bold text-sm text-slate-900 group-hover:text-indigo-600 transition">Gerakkan Robot</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Eksplorasi kendali servo dan rangkai urutan gerakan robot.</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-blue-600">north_east</span>
            </a>
        </div>
    </section>

    <!-- SECTION FITUR 3 KARTU GELAP -->
    <section id="fitur" class="bg-[#0F172A] text-white py-20 relative overflow-hidden z-10">
        <div class="max-w-7xl mx-auto px-8 relative z-10">
            <div class="inline-flex items-center gap-2 text-lime-400 font-mono text-[11px] font-bold tracking-wider uppercase mb-3">
                <span>■ PERALATAN KECIL, KEMUNGKINAN BESAR</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-14">
                <div class="lg:col-span-7">
                    <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight leading-snug">
                        Dari ide di layar ke gerakan di meja praktik.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Tiga fitur inti untuk menjembatani pemrograman visual dengan eksplorasi mekanika dan IoT.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white text-slate-900 p-7 rounded-3xl space-y-6 flex flex-col justify-between hover-lift shadow-lg">
                    <div class="space-y-5">
                        <div class="bg-[#EEF2FF] p-6 rounded-2xl text-center space-y-2 border border-indigo-50">
                            <div class="flex items-center justify-center gap-4 text-blue-600">
                                <span class="material-symbols-outlined text-xl">desktop_windows</span>
                                <span class="text-xs">← · · · →</span>
                                <span class="material-symbols-outlined text-xl">precision_manufacturing</span>
                            </div>
                            <p class="font-mono text-[11px] font-bold text-blue-600 uppercase">BROWSER ↔ WEBSOCKET ↔ ESP32</p>
                            <p class="text-[11px] text-slate-400">Ilustrasi jalur komunikasi</p>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Kendali Robot via Browser</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Hubungkan browser ke ESP32 lewat WebSocket di jaringan WiFi lokal dan gerakkan keempat servo secara langsung. Firmware contoh disertakan.</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center gap-1.5 text-blue-600 font-mono text-[11px] font-bold">
                        <span class="material-symbols-outlined text-sm">wifi</span> KENDALI VIA BROWSER
                    </div>
                </div>

                <div class="bg-white text-slate-900 p-7 rounded-3xl space-y-6 flex flex-col justify-between hover-lift shadow-lg">
                    <div class="space-y-5">
                        <div class="bg-[#EEF2FF] p-6 rounded-2xl text-center space-y-2 border border-indigo-50">
                            <div class="flex items-center justify-center gap-3 text-blue-600">
                                <span class="material-symbols-outlined text-xl">menu</span>
                                <span class="text-xs">→</span>
                                <span class="material-symbols-outlined text-xl">tune</span>
                                <span class="text-xs">→</span>
                                <span class="material-symbols-outlined text-xl">description</span>
                            </div>
                            <p class="font-mono text-[11px] font-bold text-blue-600 uppercase">BLOK → KODE → ESP32</p>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Panduan Firmware ESP32</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Contoh program ESP32 dengan ESP32Servo disertai langkah unggah lewat Arduino IDE, agar siswa tetap fokus pada logika gerak.</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center gap-1.5 text-blue-600 font-mono text-[11px] font-bold">
                        <span class="material-symbols-outlined text-sm">send</span> LANGKAH UNGGAH FIRMWARE
                    </div>
                </div>

                <div class="bg-white text-slate-900 p-7 rounded-3xl space-y-6 flex flex-col justify-between hover-lift shadow-lg">
                    <div class="space-y-5">
                        <div class="bg-[#EEF2FF] p-5 rounded-2xl space-y-2 border border-indigo-50 font-mono text-[11px]">
                            <p class="text-slate-400 font-bold uppercase mb-1">CONTOH LANGKAH MAKRO</p>
                            <div class="bg-white p-2 rounded border border-slate-200 flex justify-between">
                                <span class="text-blue-600 font-bold">01 Base 90°</span>
                                <span class="text-slate-600">Shoulder 45°</span>
                            </div>
                            <div class="bg-white p-2 rounded border border-slate-200 flex justify-between">
                                <span class="text-blue-600 font-bold">02 Base 0°</span>
                                <span class="text-slate-600">Shoulder 60°</span>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Latihan Makro</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Rekam langkah koordinat servo menjadi urutan gerak, lalu jalankan berulang untuk mempelajari pola dan konsistensi.</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center gap-1.5 text-blue-600 font-mono text-[11px] font-bold">
                        <span class="material-symbols-outlined text-sm">repeat</span> REKAM LANGKAH, ULANGI GERAK
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION LANGKAH & TARGET PENGGUNA -->
    <section class="max-w-7xl mx-auto px-8 py-20 relative z-10 border-b border-blue-400/30 border-dashed">
        <div class="inline-flex items-center gap-2 text-blue-600 font-mono text-[11px] font-bold tracking-wider uppercase mb-3">
            <span>■ LANGKAH PERTAMA DI LAB</span>
        </div>
        
        <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight mb-12">
            Mulai sederhana. Terus bereksperimen.
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16 relative">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-mono font-bold text-xs flex items-center justify-center">01</span>
                    <div class="h-0.5 flex-1 bg-slate-200"></div>
                    <span class="material-symbols-outlined text-blue-600 text-base">widgets</span>
                </div>
                <h3 class="font-bold text-base text-slate-900">Buka ruang belajar</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Masuk ke dashboard dari browser. Pilih Belajar Coding atau Gerakkan Robot sesuai tujuan praktik.</p>
            </div>

            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-mono font-bold text-xs flex items-center justify-center">02</span>
                    <div class="h-0.5 flex-1 bg-slate-200"></div>
                    <span class="material-symbols-outlined text-blue-600 text-base">extension</span>
                </div>
                <h3 class="font-bold text-base text-slate-900">Rangkai ide pertama</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Susun blok perintah dan tentukan posisi servo. Mulai sederhana untuk memahami hubungan logika dan gerak.</p>
            </div>

            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-mono font-bold text-xs flex items-center justify-center">03</span>
                    <div class="h-0.5 flex-1 bg-slate-200"></div>
                    <span class="material-symbols-outlined text-blue-600 text-base">repeat</span>
                </div>
                <h3 class="font-bold text-base text-slate-900">Coba, amati, ulangi</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Pelajari urutan gerakan bersama instruktur. Rekam langkah sebagai makro untuk latihan berikutnya.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-slate-50/80 p-8 rounded-3xl border border-slate-200 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">school</span>
                    </div>
                    <div>
                        <span class="font-mono text-[11px] font-bold text-blue-600 uppercase">UNTUK SISWA</span>
                        <h3 class="font-bold text-lg text-slate-900">Berani mencoba sejak awal.</h3>
                    </div>
                </div>
                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Belajar logika tanpa tersandung kesalahan sintaks.
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Hubungkan konsep pemrograman dengan gerakan nyata.
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Eksplorasi IoT dan mekanika lewat praktik bertahap.
                    </li>
                </ul>
            </div>

            <div class="bg-slate-50/80 p-8 rounded-3xl border border-slate-200 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-lime-100 text-lime-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">co_present</span>
                    </div>
                    <div>
                        <span class="font-mono text-[11px] font-bold text-lime-700 uppercase">UNTUK GURU & INSTRUKTUR</span>
                        <h3 class="font-bold text-lg text-slate-900">Fokus membimbing, bukan instalasi.</h3>
                    </div>
                </div>
                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Simulasi berjalan di browser tanpa instalasi tambahan.
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Gunakan blok visual untuk menjelaskan alur program.
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-blue-600 text-sm">check</span>
                        Dampingi latihan koordinat servo dan urutan makro.
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- BANNER CTA -->
    <section class="max-w-7xl mx-auto px-8 py-12 relative z-10">
        <div class="bg-blue-600 rounded-3xl p-10 text-white flex flex-col lg:flex-row items-center justify-between gap-8 shadow-xl shadow-blue-600/20 relative overflow-hidden">
            <div class="flex items-center gap-6 relative z-10">
                <!-- LOGO LENGAN ROBOT ORI BANNER -->
                <div class="w-20 h-20 bg-blue-700/60 rounded-2xl border border-blue-400/40 flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-lime-300 text-5xl">precision_manufacturing</span>
                </div>
                <div class="space-y-2">
                    <span class="font-mono text-[11px] font-bold tracking-wider text-blue-200 uppercase">IDE BERIKUTNYA ADA DI TANGANMU</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight">Siap membuat gerakan pertamamu?</h2>
                    <p class="text-blue-100 text-xs">Bawa rasa ingin tahumu ke dashboard ROBO-LEARN.</p>
                </div>
            </div>

            <div class="text-right space-y-2 relative z-10">
                <a href="{{ route('simulasi') }}" class="bg-lime-300 hover:bg-lime-400 text-slate-900 font-extrabold text-xs px-7 py-4 rounded-xl shadow-md transition duration-300 inline-flex items-center gap-2 hover-lift">
                    Masuk Dashboard <span class="material-symbols-outlined text-sm">north_east</span>
                </a>
                <p class="font-mono text-[11px] text-blue-200 uppercase tracking-wider">APLIKASI KONTROL · WEB LARAVEL</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 bg-white py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 md:grid-cols-3 gap-8 items-start mb-12">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-sm">precision_manufacturing</span>
                    </div>
                    <span class="font-extrabold text-base text-slate-900 tracking-wider">ROBO-LEARN</span>
                </div>
                <p class="text-xs text-slate-500 max-w-xs leading-relaxed">Ruang belajar pemrograman visual dan eksplorasi lengan robot 4-axis untuk praktik SMK.</p>
            </div>

            <div class="text-xs text-slate-600 space-y-1.5">
                <p class="font-bold text-slate-900 uppercase font-mono text-[11px] mb-2">Identitas pengembang</p>
                <p class="font-medium text-slate-800">Adindra Hakim Mulyawan (2430511048)</p>
                <p class="text-slate-500">Teknik Informatika</p>
                <p class="text-slate-500">Universitas Muhammadiyah Sukabumi</p>
            </div>

            <div class="text-xs text-slate-600 space-y-1.5 md:text-right">
                <p class="font-bold text-slate-900 uppercase font-mono text-[11px] mb-2">Dokumentasi & repositori</p>
                <a href="https://github.com/adindrax-hub/robo-learn" target="_blank" class="text-blue-600 font-medium hover:underline block">github.com/adindrax-hub/robo-learn</a>
                <p class="text-slate-400 text-[11px]">Tugas Pemrograman Web & ADPL 2026</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center text-[11px] font-mono text-slate-400 gap-2">
            <p>ROBO-LEARN / BELAJAR · RANGKAI · GERAKKAN</p>
            <p>BUILD [v1.0 · PROTOTIPE] · KOMPATIBEL DENGAN ESP32</p>
        </div>
    </footer>

</body>
</html>