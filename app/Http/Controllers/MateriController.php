<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    /** Daftar materi praktikum untuk semua pengguna yang sudah login (siswa, guru, admin). */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $like = '%' . addcslashes($search, '%_\\') . '%';

        $dokumens = Dokumen::query()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like)
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('materi', compact('dokumens', 'search'));
    }
}
