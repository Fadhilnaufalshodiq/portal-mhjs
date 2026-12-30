@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-slate-900 dark:text-white text-3xl font-bold">Segala Jenis Form</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Kelola file form pengajuan dan formulir lainnya untuk diunduh user.</p>
        </div>
        <a href="{{ route('admin.form-documents.create') }}"
            class="inline-flex items-center gap-2 px-4 h-10 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
            <span class="material-symbols-outlined text-[20px]">upload_file</span>
            Upload Form
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-border-light dark:border-border-dark text-slate-500">
                    <th class="py-3 px-4">Judul Form</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Deskripsi</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light dark:divide-border-dark">
                @forelse($forms as $form)
                    <tr>
                        <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">{{ $form->title }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded bg-primary/10 text-primary text-xs font-bold">
                                {{ $form->category }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $form->description ?? '-' }}</td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('landing.forms.download', $form->id) }}"
                                    class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg" title="Download">
                                    <span class="material-symbols-outlined text-[18px]">download</span>
                                </a>
                                <a href="{{ route('admin.form-documents.edit', $form->id) }}"
                                    class="p-1.5 text-amber-500 hover:bg-amber-50 rounded-lg" title="Edit">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="{{ route('admin.form-documents.destroy', $form->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus form ini?')">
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
                        <td colspan="4" class="py-10 text-center text-slate-500">Belum ada form yang diunggah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $forms->links() }}
    </div>
</div>
@endsection