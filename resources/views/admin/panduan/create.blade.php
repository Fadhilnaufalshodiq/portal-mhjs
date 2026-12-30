@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white dark:bg-slate-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 mt-6">
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Tambah Dokumen Baru</h2>
    <p class="text-xs text-gray-500 mb-6">Unggah berkas PDF berserta kelengkapan informasinya.</p>

    <form action="{{ route('admin.internal-informations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul Dokumen / Publikasi</label>
            <input type="text" name="title" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring focus:ring-primary/20 dark:bg-slate-700 dark:text-white text-sm" placeholder="Contoh: Alur Operasional SIMRS Ruang IGD">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori Dokumen</label>
            <select name="type" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary/20 dark:bg-slate-700 dark:text-white text-sm">
                <option value="tutorial">Tutorial Departemen (Modul Kerja/SOP)</option>
                <option value="memo">Internal MEMO (Nota Dinas Resmi)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rincian Ringkas Teks (Opsional)</label>
            <textarea name="content" rows="4" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary/20 dark:bg-slate-700 dark:text-white text-sm" placeholder="Tuliskan intisari informasi berkas di sini..."></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Berkas Lampiran (Wajib Ekstensi PDF)</label>
            <input type="file" name="attachment" accept="application/pdf" class="mt-1 block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
            <p class="text-[11px] text-gray-400 mt-1">Ukuran berkas PDF yang didukung maksimal 15 Megabytes.</p>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('admin.internal-informations.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-medium transition-colors">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary/95 text-white rounded-lg text-xs font-medium shadow transition-colors">Simpan & Publikasikan</button>
        </div>
    </form>
</div>
@endsection
