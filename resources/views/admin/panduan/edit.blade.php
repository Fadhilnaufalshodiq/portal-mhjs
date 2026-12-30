@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white dark:bg-slate-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 mt-6">
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Perbarui Dokumen</h2>
    <p class="text-xs text-gray-500 mb-6">Ubah data informasi internal berkas terdaftar.</p>

    <form action="{{ route('admin.internal-informations.update', $information->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul Dokumen / Publikasi</label>
            <input type="text" name="title" value="{{ old('title', $information->title) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary text-sm dark:bg-slate-700 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori Dokumen</label>
            <select name="type" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary text-sm dark:bg-slate-700 dark:text-white">
                <option value="tutorial" {{ $information->type === 'tutorial' ? 'selected' : '' }}>Tutorial Departemen (Modul Kerja/SOP)</option>
                <option value="memo" {{ $information->type === 'memo' ? 'selected' : '' }}>Internal MEMO (Nota Dinas Resmi)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rincian Ringkas Teks (Opsional)</label>
            <textarea name="content" rows="4" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary text-sm dark:bg-slate-700 dark:text-white">{{ old('content', $information->content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ganti Berkas Lampiran PDF (Biarkan kosong jika tidak diubah)</label>
            <input type="file" name="attachment" accept="application/pdf" class="mt-1 block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
            @if($information->attachment_url)
                <p class="text-xs text-green-600 dark:text-green-400 mt-2 font-medium flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[14px]">link</span> Arsip PDF saat ini sudah tersimpan di server.
                </p>
            @endif
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('admin.internal-informations.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-300 rounded-lg text-xs font-medium">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-xs font-medium shadow">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection
