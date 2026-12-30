@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-slate-900 dark:text-white text-3xl font-bold">Daftar Telepon (Extension)</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Kelola nomor extension departemen, area, lantai, dan tower MHJS.</p>
        </div>
        <a href="{{ route('admin.phone-extensions.create') }}"
            class="inline-flex items-center gap-2 px-4 h-10 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
            <span class="material-symbols-outlined text-[20px]">add</span>
            Tambah Extension
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.phone-extensions.index') }}" method="GET" class="max-w-sm flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari departemen, area, atau ext..."
            class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-surface-dark text-sm">
        @if(request()->filled('search'))
            <a href="{{ route('admin.phone-extensions.index') }}"
                class="px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-sm font-semibold flex items-center">
                Reset
            </a>
        @endif
    </form>

        <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-slate-900 dark:text-white text-3xl font-bold">Daftar Telepon (Extension)</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Kelola nomor extension departemen, area, lantai, dan tower MHJS.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.phone-extensions.export') }}"
                class="inline-flex items-center gap-1.5 px-3.5 h-10 rounded-lg border border-emerald-600 text-emerald-700 bg-emerald-50 text-sm font-semibold hover:bg-emerald-100 transition-colors">
                <span class="material-symbols-outlined text-[19px]">download</span>
                Export CSV
            </a>

            <button type="button" onclick="document.getElementById('importBox').classList.toggle('hidden')"
                class="inline-flex items-center gap-1.5 px-3.5 h-10 rounded-lg border border-blue-600 text-blue-700 bg-blue-50 text-sm font-semibold hover:bg-blue-100 transition-colors">
                <span class="material-symbols-outlined text-[19px]">upload_file</span>
                Import CSV
            </button>

            <a href="{{ route('admin.phone-extensions.create') }}"
                class="inline-flex items-center gap-2 px-4 h-10 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Extension
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    @error('file')
        <div class="p-4 bg-red-50 text-red-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">error</span>
            {{ $message }}
        </div>
    @enderror

    <!-- Box Upload Import CSV -->
    <div id="importBox" class="{{ $errors->has('file') ? '' : 'hidden' }} bg-white dark:bg-surface-dark rounded-xl border border-blue-200 dark:border-slate-700 p-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Import Data Massal (CSV / Excel)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Upload file <strong>.csv</strong> (kolom: <code>department, area_name, floor, tower, extension_number</code>).
                </p>
                <a href="{{ route('admin.phone-extensions.template') }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:underline mt-2">
                    <span class="material-symbols-outlined text-[16px]">description</span>
                    Download Template CSV
                </a>
            </div>

            <form action="{{ route('admin.phone-extensions.import') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-wrap items-center gap-2">
                @csrf
                <input type="file" name="file" accept=".xlsx,.csv,.txt" required
                    class="text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                <button type="submit"
                    class="px-4 h-9 rounded-lg bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition-colors">
                    Upload & Import
                </button>
            </form>
        </div>
    </div>


    <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-border-light dark:border-border-dark text-slate-500">
                    <th class="py-3 px-4">No</th>
                    <th class="py-3 px-4">Departemen</th>
                    <th class="py-3 px-4">Nama Area</th>
                    <th class="py-3 px-4">Lantai</th>
                    <th class="py-3 px-4">Tower</th>
                    <th class="py-3 px-4">Nomor Extension</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse($extensions as $index => $ext)
                    <tr>
                        <td class="py-3 px-4">{{ $extensions->firstItem() + $index }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">{{ $ext->department }}</td>
                        <td class="py-3 px-4">{{ $ext->area_name }}</td>
                        <td class="py-3 px-4">{{ $ext->floor ?: '-' }}</td>
                        <td class="py-3 px-4">{{ $ext->tower ?: '-' }}</td>
                        <td class="py-3 px-4 font-bold text-primary">{{ $ext->extension_number }}</td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.phone-extensions.edit', $ext->id) }}"
                                    class="p-1.5 text-amber-500 hover:bg-amber-50 rounded-lg" title="Edit">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="{{ route('admin.phone-extensions.destroy', $ext->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus extension ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg" title="Hapus">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500">Belum ada data extension telepon.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $extensions->links() }}
    </div>
</div>
@endsection
