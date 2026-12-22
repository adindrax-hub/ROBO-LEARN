<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        <!-- NOTIFIKASI SUCCESS -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM UPLOAD MULTI-FILE -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Unggah Dokumen Baru</h2>
            
            <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Judul Dokumen</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Masukkan judul file...">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Keterangan singkat..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pilih Berkas (PDF, Word, Excel, PPT, Image, ZIP, CSV - Max 10MB)</label>
                    <input type="file" name="file_upload" required 
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.png,.jpg,.jpeg,.txt,.csv"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-6 py-3 rounded-xl transition">
                    Simpan & Unggah Berkas
                </button>
            </form>
        </div>

        <!-- TABEL DAFTAR DOKUMEN -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Daftar Berkas Terunggah</h3>
            </div>

            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase">
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Judul & Nama File</th>
                        <th class="p-4">Ukuran</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($dokumens as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4">
                                <span class="material-symbols-outlined text-blue-600 text-2xl">
                                    {{ $item->file_icon }}
                                </span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900">{{ $item->title }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $item->file_name }}</p>
                            </td>
                            <td class="p-4 font-mono text-slate-500">
                                {{ $item->formatted_size }}
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('dokumen.download', $item->id) }}" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-blue-50 text-blue-600 font-bold px-3 py-1.5 rounded-lg border border-slate-200 transition">
                                    <span class="material-symbols-outlined text-sm">download</span> Unduh
                                </a>

                                <form action="{{ route('dokumen.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-red-50 text-red-600 font-bold px-3 py-1.5 rounded-lg border border-slate-200 transition">
                                        <span class="material-symbols-outlined text-sm">delete</span> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-slate-400">Belum ada dokumen yang diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $dokumens->links() }}
            </div>
        </div>

    </div>
</x-app-layout>