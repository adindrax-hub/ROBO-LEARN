{{-- Menu panel untuk layar kecil (sidebar disembunyikan di bawah md). Variabel sama dengan sidebar. --}}
@php
    $alpine = $alpine ?? false;
    $active = $active ?? '';
    $on = 'bg-blue-50 text-blue-600';
    $off = 'text-slate-600';
    $item = 'px-3 py-2 rounded-lg';
@endphp
<nav class="no-print flex shrink-0 items-center gap-2 overflow-x-auto whitespace-nowrap border-b border-slate-200 bg-white px-3 py-2 text-xs font-semibold md:hidden" aria-label="Menu panel">
    @if($alpine)
        <button type="button" @click="currentTab = 'robot'; history.replaceState(null, '', '#robot')" :class="currentTab === 'robot' ? '{{ $on }}' : '{{ $off }}'" class="{{ $item }}">Robot</button>
        <button type="button" @click="currentTab = 'dokumen'; history.replaceState(null, '', '#dokumen')" :class="currentTab === 'dokumen' ? '{{ $on }}' : '{{ $off }}'" class="{{ $item }}">Dokumen</button>
    @else
        <a href="{{ route('dashboard') }}#robot" class="{{ $item }} {{ $off }}">Robot</a>
        <a href="{{ route('dashboard') }}#dokumen" class="{{ $item }} {{ $off }}">Dokumen</a>
    @endif
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="{{ $item }} {{ $active === 'pengguna' ? $on : $off }}">Pengguna</a>
    @endif
    <a href="{{ route('materi.index') }}" class="{{ $item }} {{ $active === 'materi' ? $on : $off }}">Materi</a>
    <a href="{{ route('simulasi') }}" class="{{ $item }} {{ $off }}">Simulasi</a>
</nav>
