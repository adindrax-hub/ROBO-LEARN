<x-guest-layout>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
        @media (prefers-reduced-motion: reduce) { .animate-fade-in { animation: none; opacity: 1 !important; } }
    </style>

    <div class="relative flex min-h-screen w-full flex-col bg-white font-sans md:flex-row">

        <!-- Ikon tengah yang membelah dua panel (hanya di layar lebar) -->
        <div class="pointer-events-none absolute left-1/2 top-1/2 z-50 hidden -translate-x-1/2 translate-y-4 md:block" aria-hidden="true">
            <span class="material-symbols-outlined notranslate drop-shadow-sm"
                  style="font-size: 48px; background: linear-gradient(90deg, #ffffff 50%, #2d74ff 50%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">
                precision_manufacturing
            </span>
        </div>

        <!-- PANEL KIRI (BIRU): perkenalan -->
        <section class="relative flex w-full flex-col items-center justify-center bg-[#2d74ff] px-8 pb-12 pt-24 text-white md:min-h-screen md:w-1/2 md:py-0">
            <a href="{{ url('/') }}" class="absolute left-6 top-6 flex items-center gap-2 text-white transition-transform duration-300 hover:scale-105 md:left-10 md:top-10" aria-label="Kembali ke beranda ROBO-LEARN">
                <span class="material-symbols-outlined notranslate" style="font-size: 24px;" aria-hidden="true">precision_manufacturing</span>
                <span class="text-xs font-bold uppercase tracking-wider">ROBO-LEARN</span>
            </a>

            <div class="animate-fade-in relative z-10 max-w-xs text-center">
                <p class="text-xl font-light leading-snug md:text-[22px]">Belajar robotika &amp; IoT</p>
                <p class="mb-3 text-2xl font-extrabold leading-snug md:text-[28px]">tanpa hambatan sintaks.</p>
                <p class="mb-8 text-sm font-light leading-relaxed text-white/90">
                    Gerakkan lengan robot 4-axis, rekam gerakannya, dan unduh materi praktikum dalam satu tempat.
                </p>
                <a href="{{ route('simulasi') }}#panduan" class="inline-block rounded-full border border-white/80 px-8 py-2.5 text-xs font-bold tracking-widest transition-all duration-300 hover:bg-white hover:text-[#2d74ff]">
                    LIHAT PANDUAN
                </a>
            </div>
        </section>

        <!-- PANEL KANAN (PUTIH): form login -->
        <section class="relative flex w-full flex-1 flex-col items-center justify-center bg-white px-6 py-10 md:w-1/2 md:px-0 md:py-0">

            <nav class="mb-10 flex items-center gap-6 text-xs font-bold uppercase tracking-widest text-slate-500 md:absolute md:right-10 md:top-10 md:mb-0" aria-label="Navigasi cepat">
                <a href="{{ url('/') }}" class="transition-colors hover:text-[#2d74ff]">Beranda</a>
                <a href="{{ route('simulasi') }}#panduan" class="transition-colors hover:text-[#2d74ff]">Panduan</a>
            </nav>

            <div class="animate-fade-in w-full max-w-[320px]" style="animation-delay: 0.2s; opacity: 0;">
                <div class="mb-10 text-center">
                    <h1 class="text-xl font-extrabold text-slate-900">Masuk ke ROBO-LEARN</h1>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Gunakan <span class="font-bold text-[#2d74ff]">username dan password</span> yang diberikan guru Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Username -->
                    <div class="relative">
                        <label for="username" class="mb-1 block text-center text-xs font-bold uppercase tracking-wider text-slate-500">Username</label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required
                               autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="mis. andi01"
                               class="peer w-full border-0 border-b border-gray-200 bg-transparent px-0 py-3 text-center text-sm font-semibold text-gray-700 outline-none transition-all placeholder:font-normal placeholder:text-gray-300 focus:ring-0">
                        <div class="pointer-events-none absolute bottom-0 left-1/2 h-0.5 w-0 bg-[#2d74ff] transition-all duration-300 peer-focus:left-0 peer-focus:w-full"></div>
                        <x-input-error :messages="$errors->get('username')" class="mt-2 text-center text-xs text-red-500" />
                    </div>

                    <!-- Password -->
                    <div class="relative">
                        <label for="password" class="mb-1 block text-center text-xs font-bold uppercase tracking-wider text-slate-500">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                                   class="peer w-full border-0 border-b border-gray-200 bg-transparent px-10 py-3 text-center text-sm font-bold text-gray-700 outline-none transition-all placeholder:text-gray-300 focus:ring-0">
                            <button type="button" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false"
                                    class="absolute right-0 top-1/2 -translate-y-1/2 p-2 text-slate-400 transition-colors hover:text-[#2d74ff]">
                                <span class="material-symbols-outlined notranslate" style="font-size: 20px;" id="toggle-password-icon" aria-hidden="true">visibility</span>
                            </button>
                            <div class="pointer-events-none absolute bottom-0 left-1/2 h-0.5 w-0 bg-[#2d74ff] transition-all duration-300 peer-focus:left-0 peer-focus:w-full"></div>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-center text-xs text-red-500" />
                    </div>

                    <!-- Tombol Masuk -->
                    <div class="pt-4 text-center">
                        <button type="submit" class="rounded-full bg-[#2d74ff] px-12 py-3 text-xs font-bold tracking-widest text-white shadow-md shadow-blue-500/30 transition-all duration-300 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d74ff]">
                            MASUK
                        </button>
                    </div>

                    <p class="pt-2 text-center text-xs leading-relaxed text-slate-400">
                        Lupa password atau belum punya akun?<br>Hubungi guru atau admin lab.
                    </p>
                </form>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const input = document.getElementById('username');
            // Fokus otomatis hanya di layar lebar agar keyboard ponsel tidak langsung menutupi layar
            if (input && window.matchMedia('(min-width: 768px)').matches) input.focus();

            const toggle = document.getElementById('toggle-password');
            const field = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');
            toggle.addEventListener('click', function () {
                const show = field.type === 'password';
                field.type = show ? 'text' : 'password';
                icon.textContent = show ? 'visibility_off' : 'visibility';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</x-guest-layout>
