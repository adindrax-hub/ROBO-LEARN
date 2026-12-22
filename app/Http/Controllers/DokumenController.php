<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::latest()->paginate(10);
        return view('admin.dokumen.index', compact('dokumens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_upload' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,png,jpg,jpeg,txt,csv',
        ]);

        if ($request->hasFile('file_upload')) {
            $file         = $request->file('file_upload');
            $originalName = $file->getClientOriginalName();
            $mimeType     = $file->getMimeType();
            $size         = $file->getSize();

            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9.-]/', '_', $originalName);
            $path     = $file->storeAs('dokumen', $filename, 'public');

            Dokumen::create([
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path'   => $path,
                'file_name'   => $originalName,
                'file_type'   => $mimeType,
                'file_size'   => $size,
            ]);
        }

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah!');
    }

    public function download($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if (!Storage::disk('public')->exists($dokumen->file_path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan di server.');
        }

        return Storage::disk('public')->download($dokumen->file_path, $dokumen->file_name);
    }

    public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus!');
    }
}