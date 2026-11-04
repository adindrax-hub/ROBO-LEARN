<x-guest-layout>
    <style>
        /* Animasi aman yang tidak merusak layout */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
    </style>

    <div class="relative flex min-h-screen w-full font-sans overflow-hidden bg-white">
        
        <!-- IKON TENGAH (Membelah 2 Warna dengan Sempurna) -->
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 translate-y-4 z-50 hover:scale-110 hover:rotate-12 transition-all duration-500 cursor-default">
            <span class="material-symbols-outlined notranslate drop-shadow-sm" 
                  style="font-size: 48px; background: linear-gradient(90deg, #ffffff 50%, #2d74ff 50%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                precision_manufacturing
            </span>
        </div>

        <!-- PANEL KIRI (BIRU) -->
        <div class="relative w-1/2 bg-[#2d74ff] flex flex-col justify-center items-center text-white">
            
            <!-- Logo Kiri Atas -->
            <div class="absolute top-10 left-10 flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-white">
                    <span class="material-symbols-outlined notranslate" style="font-size: 24px;">precision_manufacturing</span>
                    <span class="font-bold tracking-wider text-xs uppercase">ROBOLEARN</span>
                </a>
            </div>

            <!-- Teks Tengah Kiri -->
            <div class="text-center z-10 relative animate-fade-in">
                <p class="text-[22px] font-light leading-snug">Kombinasi desain luar</p>
                <p class="text-[22px] font-light leading-snug mb-2">biasa dan</p>
                <p class="text-[26px] font-extrabold leading-snug">pengembangan</p>
                <p class="text-[22px] font-extrabold leading-snug mb-8">robotika <span class="font-light">yang konsisten.</span></p>
                
                <a href="{{ route('simulasi') }}#panduan" class="inline-block border border-white/80 rounded-full px-8 py-2.5 text-[10px] font-bold tracking-widest hover:bg-white hover:text-[#2d74ff] hover:scale-105 hover:shadow-lg transition-all duration-300">
                    LIHAT PANDUAN
                </a>
            </div>

            <!-- Dekorasi Lingkaran Kecil Atas Kiri -->
            <div class="absolute right-12 top-1/2 -translate-y-12 w-2 h-2 border-2 border-white rounded-full opacity-80"></div>
        </div>

        <!-- PANEL KANAN (PUTIH) -->
        <div class="relative w-1/2 bg-white flex flex-col justify-center items-center">
            
            <!-- Navigasi Atas Kanan -->
            <div class="absolute top-10 right-10 flex items-center gap-6 text-[9px] font-bold text-[#94a3b8] uppercase tracking-widest">
                <a href="{{ url('/#tentang') }}" class="hover:text-[#2d74ff] hover:-translate-y-0.5 transition-all duration-300">Tema</a>
                <a href="{{ route('simulasi') }}#panduan" class="hover:text-[#2d74ff] hover:-translate-y-0.5 transition-all duration-300">Bantuan</a>
                <a href="{{ url('/#fitur') }}" class="hover:text-[#2d74ff] hover:-translate-y-0.5 transition-all duration-300">Blog</a>
                <a href="{{ route('login') }}" class="bg-[#5c6b89] text-white px-6 py-2.5 rounded-full hover:bg-[#2d74ff] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">LOGIN</a>
            </div>

            <!-- Area Form Tengah -->
            <div class="w-full max-w-[280px] animate-fade-in" style="animation-delay: 0.2s; opacity: 0;">
                <div class="text-center mb-12">
                    <p class="text-[#94a3b8] text-[13px] leading-relaxed font-light">
                        Kami menciptakan desain<br>
                        <span class="text-[#2d74ff] font-bold">modern dan mulus</span> untuk<br>
                        sistem Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Username -->
                    <div class="relative group">
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="admin" required autofocus
                            class="w-full text-center border-0 border-b border-gray-200 px-0 py-3 focus:ring-0 outline-none transition-all text-xs font-semibold text-gray-700 bg-transparent placeholder-gray-800 peer">
                        <div class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-[#2d74ff] transition-all duration-300 peer-focus:w-full peer-focus:left-0 pointer-events-none"></div>
                        <x-input-error :messages="$errors->get('username')" class="mt-2 text-center text-xs text-red-500" />
                    </div>

                    <!-- Password -->
                    <div class="relative group">
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full text-center border-0 border-b border-gray-200 px-0 py-3 focus:ring-0 outline-none transition-all text-xs font-bold text-gray-700 bg-transparent placeholder-gray-800 tracking-widest peer">
                        <div class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-[#2d74ff] transition-all duration-300 peer-focus:w-full peer-focus:left-0 pointer-events-none"></div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-center text-xs text-red-500" />
                    </div>

                    <!-- Tombol Masuk -->
                    <div class="pt-6 text-center">
                        <button type="submit" class="bg-[#2d74ff] text-white rounded-full px-10 py-2.5 text-[10px] font-bold tracking-widest shadow-md shadow-blue-500/30 hover:bg-blue-700 hover:shadow-lg hover:-translate-y-0.5 active:scale-95 transition-all duration-300">
                            MASUK
                        </button>
                    </div>

                    <!-- Lupa Sandi -->
                    <div class="pt-6 text-center">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[9px] font-bold text-[#cbd5e1] uppercase tracking-wider hover:text-[#2d74ff] hover:underline underline-offset-4 transition-all duration-300">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            
            <!-- Dekorasi Lingkaran Kecil Bawah Kanan -->
            <div class="absolute left-8 bottom-1/3 w-1.5 h-1.5 border-2 border-[#2d74ff] rounded-full opacity-80"></div>
        </div>
        
    </div>
</x-guest-layout>