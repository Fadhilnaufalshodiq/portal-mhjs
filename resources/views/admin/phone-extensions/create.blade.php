@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto flex flex-col gap-6">
    <div>
        <h1 class="text-slate-900 dark:text-white text-2xl font-bold">Tambah Extension Telepon</h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm">Masukkan data extension baru untuk daftar telepon MHJS.</p>
    </div>

    <form action="{{ route('admin.phone-extensions.store') }}" method="POST"
        class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 flex flex-col gap-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Departemen <span class="text-red-500">*</span></label>
            <input type="text" name="department" value="{{ old('department') }}" required
                placeholder="Contoh: IT / HRD / Nursing"
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
            @error('department') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Nama Area <span class="text-red-500">*</span></label>
            <input type="text" name="area_name" value="{{ old('area_name') }}" required
                placeholder="Contoh: IT STAFF 2 / Nurse Station"
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
            @error('area_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Lantai</label>
                <input type="text" name="floor" value="{{ old('floor') }}"
                    placeholder="Contoh: B1 / 16"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
                @error('floor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Tower</label>
                <input type="text" name="tower" value="{{ old('tower') }}" list="tower-suggestions"
                    placeholder="Contoh: Tower 1 / Tower 2 / 1"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
                <datalist id="tower-suggestions">
                    <option value="Tower 1">
                    <option value="Tower 2">
                    <option value="1">
                    <option value="2">
                </datalist>
                @error('tower') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Nomor Extension <span class="text-red-500">*</span></label>
            <input type="text" name="extension_number" value="{{ old('extension_number') }}" required
                placeholder="Contoh: 6200"
                class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
            @error('extension_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.phone-extensions.index') }}"
                class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-sm font-semibold">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
                Simpan Extension
            </button>
        </div>
    </form>
</div>
@endsection
