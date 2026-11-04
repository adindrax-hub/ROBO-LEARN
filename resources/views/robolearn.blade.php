<!DOCTYPE html>
<html class="light" lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>ROBOLEARN | Media Belajar Praktik Lengan Robotik</title>
  
  <!-- Tailwind CSS dari CDN -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
  
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#3b82f6",
            "primary-hover": "#2563eb",
            background: "#f8fafc",
            surface: "#ffffff",
            "border-subtle": "#e2e8f0",
            "text-main": "#1e293b",
            "text-muted": "#64748b",
            "accent-green": "#10b981",
            "accent-orange": "#f59e0b",
            "accent-red": "#ef4444"
          },
          borderRadius: {
            DEFAULT: "0.5rem",
            lg: "0.75rem",
            xl: "1rem",
            full: "9999px"
          },
          fontFamily: {
            sans: ["Inter", "sans-serif"],
            mono: ["JetBrains Mono", "monospace"]
          }
        }
      }
    };
  </script>
  
  <style>
    body {
      background-color: #f8fafc;
      color: #1e293b;
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
    }
    .dot-bg {
      background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 20px 20px;
    }
    .card-shadow {
      box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
    }
    .nav-tab-active {
      border-bottom: 2px solid #3b82f6 !important;
      color: #3b82f6 !important;
    }
    input[type=range] {
      -webkit-appearance: none;
      background: transparent;
    }
    input[type=range]::-webkit-slider-runnable-track {
      width: 100%;
      height: 4px;
      background: #e2e8f0;
      border-radius: 2px;
    }
    input[type=range]::-webkit-slider-thumb {
      height: 16px;
      width: 16px;
      border-radius: 50%;
      background: #3b82f6;
      cursor: pointer;
      -webkit-appearance: none;
      margin-top: -6px;
      border: 2px solid white;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .blockly-sidebar::-webkit-scrollbar {
      width: 6px;
    }
    .blockly-sidebar::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
      border-radius: 4px;
    }
  </style>
</head>
<body class="dot-bg p-6">

  <!-- Header Section (Sesuai Desain Awal) -->
  <header class="max-w-[1400px] mx-auto mb-6 flex items-center justify-between bg-white p-4 rounded-xl card-shadow border border-border-subtle">
    <div class="flex items-center gap-3">
      <div class="bg-primary/10 p-2 rounded-lg">
        <span class="material-symbols-outlined text-primary text-[28px]" data-icon="school">school</span>
      </div>
      <div>
        <h1 class="text-xl font-bold tracking-tight text-primary flex items-center gap-1">
          ROBO<span class="text-blue-900">LEARN</span>
        </h1>
        <p class="text-[10px] text-text-muted font-medium uppercase">Media Belajar Praktik Lengan Robotik SMK</p>
      </div>
    </div>
    
    <!-- Connection Form -->
    <form class="flex items-center gap-4" action="#" method="POST" id="connectForm">
      @csrf
      <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-border-subtle rounded-lg">
        <span class="w-2 h-2 rounded-full bg-accent-red animate-pulse" id="connStatusDot"></span>
        <span class="text-xs font-semibold text-text-muted" id="connStatusText">Terputus</span>
      </div>
      <input class="w-32 text-xs border-border-subtle rounded-lg px-3 py-1.5 focus:ring-primary focus:border-primary" type="text" name="ip_address" id="ipInput" value="192.168.1.100" placeholder="IP Address ESP32" />
      <button type="button" id="connectBtn" onclick="toggleConnection()" class="bg-primary hover:bg-primary-hover text-white px-4 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2 transition-all">
        <span class="material-symbols-outlined text-sm" data-icon="link">link</span>
        Sambungkan
      </button>
    </form>

<!-- Tambahkan form logout ini di dalam header, sebelah kanan form koneksi -->
<form method="POST" action="{{ route('logout') }}" class="inline">
    @csrf
    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-3.5 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all">
        <span class="material-symbols-outlined text-sm">logout</span>
        Keluar
    </button>
</form>

  </header>
     
  <!-- Main Dashboard (Desain Tailwind Asli) -->
  <main class="max-w-[1400px] mx-auto grid grid-cols-12 gap-6">
    
    <!-- Sidebar Kiri -->
    <div class="col-span-12 lg:col-span-3 space-y-6">
      <!-- Steps Guide -->
      <section class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
        <div class="flex items-center gap-2 mb-6">
          <span class="material-symbols-outlined text-primary text-xl" data-icon="help_outline">help_outline</span>
          <h2 class="font-bold text-sm text-text-main">Langkah Mudah Memulai Praktik</h2>
        </div>
        <div class="space-y-4">
          <div class="flex gap-4 p-3 rounded-lg border border-slate-100 hover:border-primary/20 transition-colors">
            <div class="flex-shrink-0 w-6 h-6 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center">1</div>
            <div>
              <p class="text-xs font-bold text-text-main">Siapkan Board &amp; Servo</p>
              <p class="text-[10px] text-text-muted mt-1 leading-relaxed">Hubungkan kabel servo SG90 ke pin GPIO ESP32 sesuai panduan.</p>
            </div>
          </div>
          <div class="flex gap-4 p-3 rounded-lg border border-slate-100 hover:border-primary/20 transition-colors">
            <div class="flex-shrink-0 w-6 h-6 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center">2</div>
            <div>
              <p class="text-xs font-bold text-text-main">Instalasi Driver</p>
              <p class="text-[10px] text-text-muted mt-1 leading-relaxed">Jalankan skrip instalasi untuk menyiapkan compiler lokal.</p>
            </div>
          </div>
          <div class="flex gap-4 p-3 rounded-lg border border-slate-100 hover:border-primary/20 transition-colors">
            <div class="flex-shrink-0 w-6 h-6 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center">3</div>
            <div>
              <p class="text-xs font-bold text-text-main">Mulai Server Kontrol</p>
              <p class="text-[10px] text-text-muted mt-1 leading-relaxed">Buka terminal, jalankan node server.js untuk memonitor trafik.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Blockly Categories -->
      <section class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
        <h2 class="font-bold text-sm text-text-main mb-4">Blok Pemrograman</h2>
        <nav class="space-y-1">
          <button class="w-full flex items-center gap-3 p-2.5 rounded-lg bg-blue-50 text-primary border border-primary/10 transition-all text-left">
            <span class="material-symbols-outlined text-lg" data-icon="account_tree">account_tree</span>
            <span class="text-xs font-bold">Logic</span>
          </button>
          <button class="w-full flex items-center gap-3 p-2.5 rounded-lg text-text-muted hover:bg-slate-50 transition-all text-left">
            <span class="material-symbols-outlined text-lg" data-icon="rebase_edit">rebase_edit</span>
            <span class="text-xs font-medium">Loops</span>
          </button>
          <button class="w-full flex items-center gap-3 p-2.5 rounded-lg text-text-muted hover:bg-slate-50 transition-all text-left">
            <span class="material-symbols-outlined text-lg" data-icon="functions">functions</span>
            <span class="text-xs font-medium">Math</span>
          </button>
          <button class="w-full flex items-center gap-3 p-2.5 rounded-lg text-text-muted hover:bg-slate-50 transition-all text-left">
            <span class="material-symbols-outlined text-lg" data-icon="precision_manufacturing">precision_manufacturing</span>
            <span class="text-xs font-medium">Hardware</span>
          </button>
        </nav>
      </section>

      <!-- Restyled Telemetry -->
      <section class="bg-white rounded-xl card-shadow border border-border-subtle p-4 space-y-4">
        <h3 class="text-[10px] font-bold text-text-muted uppercase tracking-wider">ESP32 Telemetry</h3>
        <div class="grid grid-cols-2 gap-3">
          <div class="p-2 border border-slate-100 rounded-lg">
            <p class="text-[9px] text-text-muted mb-1">CPU Load</p>
            <p class="text-sm font-bold" id="cpuLoad">14.2%</p>
          </div>
          <div class="p-2 border border-slate-100 rounded-lg">
            <p class="text-[9px] text-text-muted mb-1">RAM Used</p>
            <p class="text-sm font-bold" id="ramUsed">128<span class="text-[10px] font-medium text-text-muted">KB</span></p>
          </div>
          <div class="p-2 border border-slate-100 rounded-lg">
            <p class="text-[9px] text-text-muted mb-1">Latency</p>
            <p class="text-sm font-bold text-primary" id="latency">18ms</p>
          </div>
          <div class="p-2 border border-slate-100 rounded-lg">
            <p class="text-[9px] text-text-muted mb-1">Battery</p>
            <p class="text-sm font-bold text-accent-orange" id="battery">7.4V</p>
          </div>
        </div>
      </section>
    </div>

    <!-- Area Utama -->
    <div class="col-span-12 lg:col-span-9 space-y-6">
      
      <!-- Tab Navigasi -->
      <div class="bg-white rounded-xl card-shadow border border-border-subtle flex">
        <button id="btn-tab-manual" onclick="switchTab('manual')" class="tab-button flex-1 py-4 text-sm font-bold flex items-center justify-center gap-2 nav-tab-active border-r border-slate-50">
          <span class="material-symbols-outlined text-xl">sports_esports</span>
          Gerakkan Robot (Manual)
        </button>
        <button id="btn-tab-blockly" onclick="switchTab('blockly')" class="tab-button flex-1 py-4 text-sm font-bold text-text-muted flex items-center justify-center gap-2 hover:bg-slate-50 border-r border-slate-50 transition-colors">
          <span class="material-symbols-outlined text-xl">extension</span>
          Belajar Coding (Blockly)
        </button>
        <button id="btn-tab-panduan" onclick="switchTab('panduan')" class="tab-button flex-1 py-4 text-sm font-bold text-text-muted flex items-center justify-center gap-2 hover:bg-slate-50 transition-colors">
          <span class="material-symbols-outlined text-xl">menu_book</span>
          Panduan Praktik
        </button>
      </div>

      <!-- PANEL 1: MANUAL CONTROL -->
      <div id="panel-manual" class="tab-panel grid grid-cols-12 gap-6">
        
        <!-- Kolom Kiri Manual Control -->
        <div class="col-span-12 lg:col-span-7 space-y-6">
          <!-- Visualizer -->
          <div class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
            <div class="flex justify-between items-center mb-4">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-xl">visibility</span>
                <h3 class="font-bold text-sm text-text-main">Gambar Gerakan Lengan Robot</h3>
              </div>
            </div>
            <div class="aspect-video bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 flex items-center justify-center relative overflow-hidden">
              <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 20px 20px;"></div>
              
              <!-- Canvas untuk Animasi JavaScript -->
              <canvas id="robotCanvas" class="w-full h-full relative z-10" width="400" height="250"></canvas>
            </div>
          </div>

          <!-- Perekam Makro -->
          <div class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
            <div class="flex items-center gap-2 mb-4">
              <span class="material-symbols-outlined text-accent-red text-xl">sensors</span>
              <h3 class="font-bold text-sm text-text-main">Perekam Langkah Gerakan (Latihan Makro)</h3>
            </div>
            <div class="flex gap-3 mb-4">
              <button onclick="saveStep()" class="flex-1 py-2.5 border border-border-subtle rounded-lg text-xs font-bold flex items-center justify-center gap-2 hover:bg-slate-50">
                <span class="material-symbols-outlined text-lg">add</span> Simpan Langkah
              </button>
              <button onclick="playMacro()" id="playBtn" class="flex-1 py-2.5 bg-green-50 text-accent-green border border-accent-green/20 rounded-lg text-xs font-bold flex items-center justify-center gap-2 hover:bg-green-100 transition-colors">
                <span class="material-symbols-outlined text-lg">play_arrow</span> Mulai Putar
              </button>
              <button onclick="clearMacro()" class="flex-1 py-2.5 bg-red-50 text-accent-red border border-accent-red/20 rounded-lg text-xs font-bold flex items-center justify-center gap-2 hover:bg-red-100 transition-colors">
                <span class="material-symbols-outlined text-lg">delete</span> Hapus Semua
              </button>
            </div>
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-lg">
              <p class="text-xs text-text-muted italic" id="macroLog">Belum ada langkah yang disimpan. Ayo geser slider di samping, lalu tekan tombol "Simpan Langkah" untuk merekam!</p>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan Manual Control -->
        <div class="col-span-12 lg:col-span-5 space-y-6">
          
          <!-- Preset Posisi -->
          <div class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
            <div class="flex items-center gap-2 mb-4">
              <span class="material-symbols-outlined text-primary text-xl">bookmark</span>
              <h3 class="font-bold text-sm text-text-main">Tombol Posisi Cepat (Preset)</h3>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <button onclick="applyPreset('home')" class="p-3 border border-border-subtle rounded-lg flex items-center justify-center gap-2 hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-lg">home</span>
                <span class="text-xs font-bold">HOME</span>
              </button>
              <button onclick="applyPreset('sleep')" class="p-3 border border-border-subtle rounded-lg flex items-center justify-center gap-2 hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-lg">bedtime</span>
                <span class="text-xs font-bold">SLEEP</span>
              </button>
              <button onclick="applyPreset('pick')" class="p-3 border border-border-subtle rounded-lg flex items-center justify-center gap-2 hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-lg">vertical_align_bottom</span>
                <span class="text-xs font-bold">PICK</span>
              </button>
              <button onclick="applyPreset('place')" class="p-3 border border-border-subtle rounded-lg flex items-center justify-center gap-2 hover:border-primary hover:text-primary transition-all">
                <span class="material-symbols-outlined text-lg">vertical_align_top</span>
                <span class="text-xs font-bold">PLACE</span>
              </button>
            </div>
          </div>

          <!-- Slider Servo -->
          <div class="bg-white rounded-xl card-shadow border border-border-subtle p-5">
            <div class="flex items-center gap-2 mb-6">
              <span class="material-symbols-outlined text-primary text-xl">tune</span>
              <h3 class="font-bold text-sm text-text-main">Geser Pengatur Sudut Motor Servo</h3>
            </div>
            <div class="space-y-6">
              
              <!-- Servo 0 -->
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <p class="text-xs font-bold text-text-main">Servo 0 (Base)</p>
                  <span class="text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded" id="val0">90°</span>
                </div>
                <div class="flex items-center gap-3">
                  <button type="button" onclick="adjustServo(0,-5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">-</button>
                  <input class="flex-1 servo-slider" id="servo0" name="servo_0" max="180" min="0" type="range" value="90" oninput="updateServo(0,this.value)"/>
                  <button type="button" onclick="adjustServo(0,5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">+</button>
                </div>
              </div>
              
              <!-- Servo 1 -->
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <p class="text-xs font-bold text-text-main">Servo 1 (Shoulder)</p>
                  <span class="text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded" id="val1">45°</span>
                </div>
                <div class="flex items-center gap-3">
                  <button type="button" onclick="adjustServo(1,-5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">-</button>
                  <input class="flex-1 servo-slider" id="servo1" name="servo_1" max="180" min="0" type="range" value="45" oninput="updateServo(1,this.value)"/>
                  <button type="button" onclick="adjustServo(1,5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">+</button>
                </div>
              </div>

              <!-- Servo 2 -->
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <p class="text-xs font-bold text-text-main">Servo 2 (Elbow)</p>
                  <span class="text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded" id="val2">90°</span>
                </div>
                <div class="flex items-center gap-3">
                  <button type="button" onclick="adjustServo(2,-5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">-</button>
                  <input class="flex-1 servo-slider" id="servo2" name="servo_2" max="180" min="0" type="range" value="90" oninput="updateServo(2,this.value)"/>
                  <button type="button" onclick="adjustServo(2,5)" class="w-8 h-8 flex items-center justify-center border border-border-subtle rounded-lg text-text-muted hover:bg-slate-50">+</button>
                </div>
              </div>

            </div>
          </div>

          <button onclick="sendToRobot()" class="w-full bg-accent-green hover:bg-emerald-600 text-white py-4 rounded-xl font-bold uppercase tracking-widest text-sm card-shadow transition-all active:scale-95 flex items-center justify-center gap-3">
            <span class="material-symbols-outlined">send</span> Kirim ke Robot
          </button>
        </div>
      </div>

      <!-- PANEL 2: BLOCKLY EDITOR (DARI FOTO 1) -->
      <div id="panel-blockly" class="tab-panel hidden flex flex-col md:flex-row h-[700px] border border-border-subtle rounded-xl bg-white overflow-hidden card-shadow">
        <!-- Toolbox Sidebar -->
        <div class="w-full md:w-56 bg-[#e2e8f0] flex flex-col py-2 blockly-sidebar overflow-y-auto shrink-0 border-r border-slate-300">
          <div class="px-4 py-2 border-l-[6px] border-slate-500 text-[13px] font-semibold text-slate-700 bg-slate-300/50 cursor-pointer hover:bg-slate-300/70">Setup &amp; Loop</div>
          <div class="px-4 py-2 border-l-[6px] border-green-600 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Gerakan Robot</div>
          <div class="px-4 py-2 border-l-[6px] border-cyan-500 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Sistem WiFi</div>
          <div class="px-4 py-2 border-l-[6px] border-slate-500 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Input / Output</div>
          <div class="px-4 py-2 border-l-[6px] border-slate-500 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Waktu (Delay)</div>
          <div class="my-3 border-t border-slate-300 mx-2"></div>
          <div class="px-4 py-2 border-l-[6px] border-blue-600 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Logika</div>
          <div class="px-4 py-2 border-l-[6px] border-green-500 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Perulangan</div>
          <div class="px-4 py-2 border-l-[6px] border-indigo-600 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Matematika</div>
          <div class="px-4 py-2 border-l-[6px] border-red-500 text-[13px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-300/50">Variabel</div>
        </div>
        
        <!-- Workspace Area -->
        <div class="flex-1 relative bg-slate-50" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px;">
          <!-- Blockly Blocks HTML Representation -->
          <div class="absolute top-8 left-8">
            <div class="inline-block bg-[#5c81a6] rounded-md shadow-md p-1 cursor-move hover:ring-2 ring-blue-300 transition-all">
               <div class="flex items-center text-white text-[13px] font-bold px-2 py-1 gap-1.5">
                 <span class="material-symbols-outlined text-[16px]">settings</span> STRUKTUR PROGRAM ESP32
               </div>
               <div class="bg-[#4d6b8a] rounded p-2 mt-1 space-y-1.5 border-l-4 border-[#3e5670]">
                  <div class="bg-white/20 rounded px-2 py-2 text-white text-xs font-semibold w-56 flex justify-between items-center shadow-inner">
                    Setup (Jalankan Sekali)
                    <div class="w-5 h-4 bg-[#5c81a6] rounded-l-sm border-r border-[#3e5670]"></div>
                  </div>
                  <div class="bg-white/20 rounded px-2 py-2 text-white text-xs font-semibold w-56 flex justify-between items-center shadow-inner">
                    Loop (Jalankan Berulang)
                    <div class="w-5 h-4 bg-[#5c81a6] rounded-l-sm border-r border-[#3e5670]"></div>
                  </div>
               </div>
            </div>
          </div>

          <!-- Zoom & Trash Controls -->
          <div class="absolute bottom-6 right-6 flex flex-col gap-3">
            <button class="w-10 h-10 bg-white rounded-full shadow-md border border-slate-200 flex items-center justify-center text-slate-500 hover:text-primary transition-colors"><span class="material-symbols-outlined">my_location</span></button>
            <button class="w-10 h-10 bg-white rounded-full shadow-md border border-slate-200 flex items-center justify-center text-slate-500 hover:text-primary transition-colors"><span class="material-symbols-outlined">add</span></button>
            <button class="w-10 h-10 bg-white rounded-full shadow-md border border-slate-200 flex items-center justify-center text-slate-500 hover:text-primary transition-colors"><span class="material-symbols-outlined">remove</span></button>
            <button class="w-12 h-12 bg-white rounded-lg shadow-md border border-slate-200 flex items-center justify-center text-slate-400 mt-6 hover:text-red-500 hover:bg-red-50 transition-all"><span class="material-symbols-outlined text-2xl">delete</span></button>
          </div>
        </div>
      </div>

      <!-- PANEL 3: PANDUAN PRAKTIK (DARI FOTO 2) -->
      <div id="panel-panduan" class="tab-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Langkah-langkah -->
        <div class="col-span-1 lg:col-span-5 bg-white rounded-xl card-shadow border border-border-subtle p-6 h-fit">
           <div class="flex items-center gap-2 mb-6">
              <span class="material-symbols-outlined text-primary text-xl" data-icon="help_outline">help_outline</span>
              <h2 class="font-bold text-sm text-text-main">Langkah Mudah Memulai Praktik</h2>
           </div>
           
           <div class="space-y-4">
              <!-- Step 1 -->
              <div class="flex gap-4 p-4 rounded-xl border border-slate-100 hover:shadow-md transition-shadow bg-white relative overflow-hidden">
                 <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
                 <div class="flex-shrink-0 w-8 h-8 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">1</div>
                 <div>
                    <p class="text-sm font-bold text-text-main">Siapkan Board &amp; Servo</p>
                    <p class="text-[12px] text-text-muted mt-1 leading-relaxed">Gunakan board <b>**ESP32 (NodeMCU)**</b> dan sambungkan kabel servo SG90 Anda ke pin GPIO ESP32 (Base ke Pin 13, Bahu ke Pin 12, Siku ke Pin 14, Capit ke Pin 25).</p>
                 </div>
              </div>
              <!-- Step 2 -->
              <div class="flex gap-4 p-4 rounded-xl border border-slate-100 hover:shadow-md transition-shadow bg-white relative overflow-hidden">
                 <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
                 <div class="flex-shrink-0 w-8 h-8 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">2</div>
                 <div>
                    <p class="text-sm font-bold text-text-main">Jalankan Skrip Instalasi Awal</p>
                    <p class="text-[12px] text-text-muted mt-1 leading-relaxed">Buka folder proyek ini di komputer Anda, buka terminal, lalu jalankan perintah: <code class="bg-indigo-50 text-indigo-600 px-1 py-0.5 rounded">node setup-cli.js</code> sekali saja untuk menginstal compiler secara lokal.</p>
                 </div>
              </div>
              <!-- Step 3 -->
              <div class="flex gap-4 p-4 rounded-xl border border-slate-100 hover:shadow-md transition-shadow bg-white relative overflow-hidden">
                 <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
                 <div class="flex-shrink-0 w-8 h-8 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">3</div>
                 <div>
                    <p class="text-sm font-bold text-text-main">Mulai Server Kontrol</p>
                    <p class="text-[12px] text-text-muted mt-1 leading-relaxed">Setelah setup installer selesai, ketik: <code class="bg-indigo-50 text-indigo-600 px-1 py-0.5 rounded">node server.js</code> di terminal Anda. Lalu buka alamat <b>**http://localhost:3000**</b> pada browser Anda.</p>
                 </div>
              </div>
              <!-- Step 4 -->
              <div class="flex gap-4 p-4 rounded-xl border border-slate-100 hover:shadow-md transition-shadow bg-white relative overflow-hidden">
                 <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
                 <div class="flex-shrink-0 w-8 h-8 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">4</div>
                 <div>
                    <p class="text-sm font-bold text-text-main">Hubungkan USB &amp; Coding!</p>
                    <p class="text-[12px] text-text-muted mt-1 leading-relaxed">Colokkan ESP32 ke USB laptop. Pada tab <b>**Belajar Coding (Blockly)**</b>, pilih Port COM USB Anda, susun logika balok, lalu tekan <b>**Kirim ke Robot**</b>!</p>
                 </div>
              </div>
           </div>
        </div>
        
        <!-- Right: Kode Program -->
        <div class="col-span-1 lg:col-span-7 bg-white rounded-xl card-shadow border border-border-subtle p-6 h-fit">
           <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 gap-4">
              <div class="flex items-center gap-2">
                 <span class="material-symbols-outlined text-accent-green text-xl">code</span>
                 <h2 class="font-bold text-sm text-text-main">Program WiFi Dasar ESP32 (<code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded">firmware.ino</code>)</h2>
              </div>
              <button class="flex items-center justify-center gap-2 px-3 py-2 border border-slate-200 hover:bg-slate-50 rounded-lg text-xs font-bold text-slate-700 transition-colors shadow-sm">
                 <span class="material-symbols-outlined text-[16px]">content_copy</span> Salin Program
              </button>
           </div>
           <p class="text-[12px] text-slate-500 mb-5 leading-relaxed">
              Program C++ di bawah ini berguna jika Anda ingin mengendalikan robot nirkabel dari jarak jauh (tanpa kabel USB) menggunakan HP via Tab <b>**Gerakkan Robot (Manual)**</b>.
           </p>
           
           <div class="bg-[#1e293b] border border-slate-700 rounded-xl p-4 overflow-x-auto text-[13px] font-mono leading-relaxed text-slate-300 shadow-inner">
<pre><code><span class="text-slate-500">    } else {</span>
      parts[i] = cmd.substring(currentIdx, nextColon).toInt();
      currentIdx = nextColon + 1;
<span class="text-slate-500">    }</span>
    moveServo(i, parts[i]);
<span class="text-slate-500">  }
}</span>

<span class="text-blue-400">void</span> <span class="text-yellow-200">handleRoot</span>() {
  server.send(<span class="text-orange-300">200</span>, <span class="text-green-300">"text/plain"</span>, <span class="text-green-300">"ROBO-LEARN ESP32 4-Servo Server Aktif!"</span>);
}

<span class="text-blue-400">void</span> <span class="text-yellow-200">setup</span>() {
  Serial.begin(<span class="text-orange-300">115200</span>);
  pinMode(<span class="text-orange-300">2</span>, <span class="text-blue-300">OUTPUT</span>);
  digitalWrite(<span class="text-orange-300">2</span>, <span class="text-blue-300">LOW</span>);

  <span class="text-slate-400 italic">// Allocate hardware timers for ESP32Servo</span>
  ESP32PWM::allocateTimer(<span class="text-orange-300">0</span>);
  ESP32PWM::allocateTimer(<span class="text-orange-300">1</span>);
  ESP32PWM::allocateTimer(<span class="text-orange-300">2</span>);
  ESP32PWM::allocateTimer(<span class="text-orange-300">3</span>);

  servoBase.setPeriodHertz(<span class="text-orange-300">50</span>);
  servoShoulder.setPeriodHertz(<span class="text-orange-300">50</span>);
  servoElbow.setPeriodHertz(<span class="text-orange-300">50</span>);
  servoGripper.setPeriodHertz(<span class="text-orange-300">50</span>);

  servoBase.attach(PIN_SERVO_BASE, <span class="text-orange-300">500</span>, <span class="text-orange-300">2400</span>);
  servoShoulder.attach(PIN_SERVO_SHOULDER, <span class="text-orange-300">500</span>, <span class="text-orange-300">2400</span>);
  servoElbow.attach(PIN_SERVO_ELBOW, <span class="text-orange-300">500</span>, <span class="text-orange-300">2400</span>);
  servoGripper.attach(PIN_SERVO_GRIPPER, <span class="text-orange-300">500</span>, <span class="text-orange-300">2400</span>);
}</code></pre>
           </div>
        </div>
      </div>

    </div>
  </main>

  <!-- Footer/Terminal Section -->
  <footer class="max-w-[1400px] mx-auto mt-6 bg-slate-900 text-slate-400 p-4 rounded-xl card-shadow border border-slate-800 font-mono text-[10px] h-32 overflow-hidden relative">
    <div class="flex justify-between items-center border-b border-slate-800 pb-2 mb-2">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-sm" data-icon="terminal">terminal</span>
        <span class="uppercase tracking-widest">Communication Bus</span>
      </div>
      <span class="text-accent-green" id="wsStatus">TIDAK TERHUBUNG</span>
    </div>
    <div class="space-y-1" id="commLog">
      <div class="flex gap-3">
         <span class="text-slate-600 w-16">12:00:01</span> 
         <span class="text-sky-400 font-bold w-12">[INFO]</span> 
         <span class="text-slate-300">ROBO-LEARN Laravel Server dimulai. Menunggu koneksi...</span>
      </div>
      <div class="flex gap-3">
         <span class="text-slate-600 w-16">12:00:02</span> 
         <span class="text-yellow-400 font-bold w-12">[WARN]</span> 
         <span class="text-slate-300">WebSocket belum aktif. Masukkan IP ESP32 dan tekan Sambungkan.</span>
      </div>
    </div>
  </footer>

  <!-- SCRIPT LENGKAP HASIL GABUNGAN -->
  <script>
    /* ============================================================
       STATE & VARIABEL GLOBAL
    ============================================================ */
    const state = {
        connected : false,
        ip        : '',
        servos    : [90, 45, 90],
        macroSteps: [],
        isPlaying : false,
        ws        : null,
    };

    const PRESETS = {
        home  : [90,  90,  90],
        sleep : [90,  0,   0 ],
        pick  : [90,  120, 60],
        place : [45,  90,  45],
    };

    /* ============================================================
       LOGIKA TAB (Navigasi)
    ============================================================ */
    function switchTab(tabId) {
      document.querySelectorAll('.tab-panel').forEach(panel => {
        panel.classList.add('hidden');
      });
      
      document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('nav-tab-active', 'text-primary');
        btn.classList.add('text-text-muted');
      });

      document.getElementById('panel-' + tabId).classList.remove('hidden');
      
      const activeBtn = document.getElementById('btn-tab-' + tabId);
      activeBtn.classList.remove('text-text-muted');
      activeBtn.classList.add('nav-tab-active', 'text-primary');
    }

    /* ============================================================
       LOGIKA KONEKSI (WebSocket & Dummy Polling)
    ============================================================ */
    function toggleConnection() {
        const ip = document.getElementById('ipInput').value.trim();
        const btn = document.getElementById('connectBtn');
        const statusText = document.getElementById('connStatusText');
        const badgeDot = document.getElementById('connStatusDot');
        const wsStatus = document.getElementById('wsStatus');
        
        if (state.connected) {
            // Putuskan
            state.connected = false;
            btn.innerHTML = '<span class="material-symbols-outlined text-sm">link</span> Sambungkan';
            btn.className = 'bg-primary hover:bg-primary-hover text-white px-4 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2 transition-all';
            statusText.textContent = 'Terputus';
            badgeDot.className = 'w-2 h-2 rounded-full bg-accent-red animate-pulse';
            wsStatus.textContent = 'TIDAK TERHUBUNG';
            wsStatus.className = 'text-accent-red';
            addLog('WARN', 'Koneksi diputus oleh pengguna.');
            stopTelemetryPolling();
        } else {
            // Sambungkan
            if(!ip) { addLog('ERR', 'Mohon masukkan IP Address ESP32 terlebih dahulu.'); return; }
            state.connected = true;
            state.ip = ip;
            btn.innerHTML = '<span class="material-symbols-outlined text-sm">link_off</span> Putuskan';
            btn.className = 'bg-accent-red hover:bg-red-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold flex items-center gap-2 transition-all';
            statusText.textContent = ip;
            badgeDot.className = 'w-2 h-2 rounded-full bg-accent-green';
            wsStatus.textContent = 'ESP32_CORE [CONNECTED]';
            wsStatus.className = 'text-accent-green';
            
            addLog('INFO', `Mencoba koneksi ke ws://${ip}/ws ...`);
            setTimeout(() => {
                addLog('INFO', `Link established via websocket — IP: ${ip}`);
                startTelemetryPolling();
            }, 800);
        }
    }

    /* ============================================================
       TELEMETRY POLLING DUMMY
    ============================================================ */
    let telemetryInterval = null;
    function startTelemetryPolling() {
        fetchTelemetry(); // eksekusi pertama
        telemetryInterval = setInterval(fetchTelemetry, 3000);
    }
    function stopTelemetryPolling() {
        if(telemetryInterval) clearInterval(telemetryInterval);
        document.getElementById('cpuLoad').textContent = '—';
        document.getElementById('ramUsed').innerHTML = '—<span class="text-[10px] font-medium text-text-muted">KB</span>';
        document.getElementById('latency').textContent = '—';
        document.getElementById('battery').textContent = '—';
    }
    function fetchTelemetry() {
        // Karena ini template statis, kita gunakan dummy data 
        // Di Laravel Anda, biarkan ini menggunakan fetch() ke rute API
        const cpu = Math.floor(Math.random() * (80 - 10 + 1)) + 10;
        const ram = Math.floor(Math.random() * (200 - 80 + 1)) + 80;
        const lat = Math.floor(Math.random() * (60 - 10 + 1)) + 10;
        const bat = (Math.random() * (8.4 - 6.8) + 6.8).toFixed(1);
        
        document.getElementById('cpuLoad').textContent = cpu + '%';
        document.getElementById('ramUsed').innerHTML = ram + '<span class="text-[10px] font-medium text-text-muted">KB</span>';
        document.getElementById('latency').textContent = lat + 'ms';
        document.getElementById('battery').textContent = bat + 'V';
    }

    /* ============================================================
       LOGIKA SLIDER & PRESET SERVO
    ============================================================ */
    function updateServo(idx, val) {
        state.servos[idx] = parseInt(val);
        document.getElementById('val' + idx).innerText = val + '°';
        document.getElementById('servo' + idx).value = val;
        drawRobot(); // Update gambar kanvas
    }

    function adjustServo(idx, delta) {
        const slider = document.getElementById('servo' + idx);
        const newVal = Math.min(180, Math.max(0, parseInt(slider.value) + delta));
        updateServo(idx, newVal);
    }

    function applyPreset(name) {
        const vals = PRESETS[name];
        vals.forEach((v, i) => updateServo(i, v));
        addLog('INFO', `Preset "${name.toUpperCase()}" diterapkan: [${vals.join(', ')}]`);
    }

    function sendToRobot() {
        if (!state.connected) {
            addLog('WARN', 'Robot belum terhubung. Harap sambungkan dahulu.');
            return;
        }
        addLog('INFO', `→ Mengirim: {"s0":${state.servos[0]}, "s1":${state.servos[1]}, "s2":${state.servos[2]}}`);
    }

    /* ============================================================
       LOGIKA MAKRO RECORDER
    ============================================================ */
    function saveStep() {
        const step = [...state.servos];
        state.macroSteps.push(step);
        renderMacroLog();
        addLog('INFO', `Langkah #${state.macroSteps.length} disimpan: [${step.join(', ')}]°`);
    }

    function renderMacroLog() {
        const el = document.getElementById('macroLog');
        if (state.macroSteps.length === 0) {
            el.innerHTML = 'Belum ada langkah yang disimpan. Ayo geser slider di samping, lalu tekan tombol "Simpan Langkah" untuk merekam!';
            return;
        }
        el.innerHTML = state.macroSteps.map((s, i) =>
            `<span class="font-bold text-primary">Langkah ${i+1}:</span> Base=${s[0]}° | Shoulder=${s[1]}° | Elbow=${s[2]}°`
        ).join('<br>');
    }

    function clearMacro() {
        state.macroSteps = [];
        renderMacroLog();
        addLog('WARN', 'Semua rekaman langkah dihapus.');
    }

    async function playMacro() {
        if (state.macroSteps.length === 0) { addLog('WARN', 'Tidak ada langkah untuk diputar.'); return; }
        if (state.isPlaying) return;
        
        state.isPlaying = true;
        const btn = document.getElementById('playBtn');
        btn.innerHTML = '<span class="material-symbols-outlined text-lg">pause</span> Memutar...';
        
        for (let i = 0; i < state.macroSteps.length; i++) {
            const step = state.macroSteps[i];
            step.forEach((v, idx) => updateServo(idx, v));
            addLog('INFO', `▶ Langkah ${i+1}/${state.macroSteps.length}: [${step.join(', ')}]°`);
            await new Promise(r => setTimeout(r, 800)); // Delay simulasi
        }

        state.isPlaying = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-lg">play_arrow</span> Mulai Putar';
    }

    /* ============================================================
       LOGIKA TERMINAL/COMMUNICATION BUS
    ============================================================ */
    function addLog(level, msg) {
        const logBox = document.getElementById('commLog');
        const now = new Date();
        const time = now.toTimeString().slice(0, 8);
        
        let colorCls = 'text-sky-400';
        if(level === 'WARN') colorCls = 'text-yellow-400';
        if(level === 'ERR')  colorCls = 'text-red-400';

        const row = document.createElement('div');
        row.className = 'flex gap-3';
        row.innerHTML = `
            <span class="text-slate-600 w-16">${time}</span> 
            <span class="${colorCls} font-bold w-12">[${level}]</span> 
            <span class="text-slate-300">${msg}</span>
        `;
        logBox.appendChild(row);
        logBox.scrollTop = logBox.scrollHeight; // Auto scroll to bottom
    }

    /* ============================================================
       CANVAS 2D VISUALIZER (Karya Anda dari kode sebelumnya)
    ============================================================ */
    const canvas = document.getElementById('robotCanvas');
    const ctx = canvas.getContext('2d');

    function drawRobot() {
        // Set canvas dimensions based on CSS size
        canvas.width = canvas.parentElement.clientWidth;
        canvas.height = canvas.parentElement.clientHeight;
        
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        const cx = canvas.width / 2;
        const cy = canvas.height - 30;

        // Base platform
        ctx.fillStyle = '#1e293b';
        ctx.beginPath();
        ctx.roundRect(cx - 30, cy, 60, 20, 4);
        ctx.fill();

        // Arm segments lengths
        const L1 = 70, L2 = 55, L3 = 35;

        // Angles (Math)
        const baseAngle = ((state.servos[0] - 90) * Math.PI) / 180;
        const shoulderAngle = ((90 - state.servos[1]) * Math.PI) / 180;
        const elbowAngle = ((90 - state.servos[2]) * Math.PI) / 180;

        const j1x = cx + Math.sin(baseAngle) * 0;
        const j1y = cy;

        const seg1Angle = shoulderAngle + baseAngle - Math.PI / 2;
        const j2x = j1x + Math.cos(seg1Angle) * L1;
        const j2y = j1y + Math.sin(seg1Angle) * L1;

        const seg2Angle = seg1Angle + elbowAngle;
        const j3x = j2x + Math.cos(seg2Angle) * L2;
        const j3y = j2y + Math.sin(seg2Angle) * L2;

        const j4x = j3x + Math.cos(seg2Angle) * L3;
        const j4y = j3y + Math.sin(seg2Angle) * L3;

        // Draw segments
        function drawSegment(x1, y1, x2, y2, color, width) {
            ctx.beginPath();
            ctx.moveTo(x1, y1);
            ctx.lineTo(x2, y2);
            ctx.strokeStyle = color;
            ctx.lineWidth = width;
            ctx.lineCap = 'round';
            ctx.stroke();
        }

        drawSegment(j1x, j1y, j2x, j2y, '#3b82f6', 10);
        drawSegment(j2x, j2y, j3x, j3y, '#60a5fa', 8);
        drawSegment(j3x, j3y, j4x, j4y, '#93c5fd', 6);

        // Draw joints
        function drawJoint(x, y, r, color) {
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fillStyle = color;
            ctx.fill();
            ctx.strokeStyle = '#fff';
            ctx.lineWidth = 2;
            ctx.stroke();
        }

        drawJoint(j1x, j1y, 10, '#1d4ed8');
        drawJoint(j2x, j2y, 8, '#1d4ed8');
        drawJoint(j3x, j3y, 6, '#3b82f6');

        // Gripper
        ctx.strokeStyle = '#fbbf24';
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        const gpAngle = seg2Angle;
        const gpPerp = gpAngle + Math.PI / 2;
        ctx.beginPath();
        ctx.moveTo(j4x + Math.cos(gpPerp) * 6, j4y + Math.sin(gpPerp) * 6);
        ctx.lineTo(j4x + Math.cos(gpAngle) * 10 + Math.cos(gpPerp) * 6, j4y + Math.sin(gpAngle) * 10 + Math.sin(gpPerp) * 6);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(j4x - Math.cos(gpPerp) * 6, j4y - Math.sin(gpPerp) * 6);
        ctx.lineTo(j4x + Math.cos(gpAngle) * 10 - Math.cos(gpPerp) * 6, j4y + Math.sin(gpAngle) * 10 - Math.sin(gpPerp) * 6);
        ctx.stroke();
    }

    // Call drawRobot on load and on window resize
    window.addEventListener('load', drawRobot);
    window.addEventListener('resize', drawRobot);

  </script>
</body>
</html>
