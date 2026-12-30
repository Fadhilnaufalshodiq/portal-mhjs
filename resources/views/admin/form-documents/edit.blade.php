@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto flex flex-col gap-6">
    <div>
        <h1 class="text-slate-900 dark:text-white text-2xl font-bold">Edit Form</h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm">Perbarui informasi atau ganti file form.</p>
    </div>

    <form action="{{ route('admin.form-documents.update', $formDocument->id) }}" method="POST" enctype="multipart/form-data"
        class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Judul Form</label>
            <input type="text" name="title" value="{{ old('title', $formDocument->title) }}" required
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent text-sm">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Kategori</label>
            <select name="category" required
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-sm">
                <option value="Form Pengajuan" {{ old('category', $formDocument->category) == 'Form Pengajuan' ? 'selected' : '' }}>Form Pengajuan</option>
                <option value="Form Operasional & HR" {{ old('category', $formDocument->category) == 'Form Operasional & HR' ? 'selected' : '' }}>Form Operasional & HR</option>
                <option value="Form Lainnya" {{ old('category', $formDocument->category) == 'Form Lainnya' ? 'selected' : '' }}>Form Lainnya</option>
            </select>
            @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3"
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent text-sm">{{ old('description', $formDocument->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1 text-slate-700 dark:text-slate-200">Ganti File Form (Opsional)</label>
            <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
            <p class="text-xs text-slate-400 mt-1">
                File saat ini: <a href="{{ route('landing.forms.download', $formDocument->id) }}" class="text-primary underline">Unduh file tersimpan</a>
            </p>
            @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.form-documents.index') }}"
                class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-sm font-semibold">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
                Update Form
            </button>
        </div>
    </form>
</div>
@endsection