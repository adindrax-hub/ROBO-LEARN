{{--
    Sidebar panel Admin/Guru, dipakai Dashboard, Kelola Pengguna, dan Materi agar tampilannya seragam.
    $active : robot | dokumen | pengguna | materi | simulasi
    $alpine : true di Dashboard (Robot/Dokumen berupa tab Alpine pada halaman yang sama)
--}}
@php
    $alpine = $alpine ?? false;
    $active = $active ?? '';
    $on = 'bg-blue-50 text-blue-600 font-semibold';
    $off = 'text-slate-600 hover:bg-slate-50 hover:text-blue-600 font-medium';
    $row = 'w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs transition text-left';
@endphp
<aside class="no-print hidden w-64 shrink-0 flex-col justify-between border-r border-slate-200 bg-white md:flex">
    <div>
        <a href="{{ route('dashboard') }}" class="flex h-16 items-center gap-2 border-b border-slate-100 px-6" aria-label="ROBO-LEARN, ke dashboard">
            <span class="material-symbols-outlined text-blue-600" aria-hidden="true">precision_manufacturing</span>
            <span class="text-sm font-bold tracking-widest text-slate-900">ROBO<span class="text-blue-600">LEARN</span></span>
        </a>
        <nav class="space-y-1 p-4" aria-label="Menu panel">
            @if($alpine)
                <button type="button" @click="currentTab = 'robot'; history.replaceState(null, '', '#robot')"
                        :class="currentTab === 'robot' ? '{{ $on }}' : '{{ $off }}'" class="{{ $row }}">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span> Kelola Robot
                </button>
                <button type="button" @click="currentTab = 'dokumen'; history.replaceState(null, '', '#dokumen')"
                        :class="currentTab === 'dokumen' ? '{{ $on }}' : '{{ $off }}'" class="{{ $row }}">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">folder_open</span> Kelola Dokumen
                </button>
            @else
                <a href="{{ route('dashboard') }}#robot" class="{{ $row }} {{ $off }}">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span> Kelola Robot
                </a>
                <a href="{{ route('dashboard') }}#dokumen" class="{{ $row }} {{ $off }}">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">folder_open</span> Kelola Dokumen
                </a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="{{ $row }} {{ $active === 'pengguna' ? $on : $off }}" @if($active === 'pengguna') aria-current="page" @endif>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">group</span> Kelola Pengguna
                </a>
            @endif
            <a href="{{ route('materi.index') }}" class="{{ $row }} {{ $active === 'materi' ? $on : $off }}" @if($active === 'materi') aria-current="page" @endif>
                <span class="material-symbols-outlined text-base" aria-hidden="true">menu_book</span> Lihat Materi
            </a>
            <a href="{{ route('simulasi') }}" class="{{ $row }} {{ $off }}">
                <span class="material-symbols-outlined text-base" aria-hidden="true">smart_toy</span> Ruang Simulasi
            </a>
            <a href="{{ url('/') }}" class="{{ $row }} {{ $off }} mt-4">
                <span class="material-symbols-outlined text-base" aria-hidden="true">home</span> Lihat Landing Page
            </a>
        </nav>
    </div>
    <div class="border-t border-slate-100 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span> Keluar Sistem
            </button>
        </form>
    </div>
</aside>
