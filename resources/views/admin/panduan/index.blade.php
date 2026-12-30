@extends('layouts.admin')

@section('content')
@php($currentUser = auth()->user())
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen Panduan & Memo</h1>
            <p class="text-sm text-gray-500">Kelola berkas publikasi modul operasional dan nota internal rumah sakit.</p>
        </div>
        <a href="{{ route('admin.internal-informations.create') }}" class="bg-primary hover:bg-primary/90 text-white font-medium py-2 px-4 rounded-lg text-sm inline-flex items-center gap-1.5 shadow">
            <span class="material-symbols-outlined text-[18px]">add</span> Tambah Data Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 font-medium">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 shadow rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-slate-700 border-b border-gray-200 dark:border-gray-600 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                    <th class="px-6 py-4">Judul Dokumen</th>
                    <th class="px-6 py-4">Jenis</th>
                    <th class="px-6 py-4">Lampiran PDF</th>
                    <th class="px-6 py-4 text-center">Aksi / Operasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                @forelse($informations as $info)
                    @php($canManage = $currentUser && ($currentUser->isAdmin() || (int) $currentUser->id === (int) ($info->user_id ?? 0)))
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $info->title }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold uppercase {{ $info->type === 'tutorial' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $info->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($info->attachment_url)
                                <span class="text-green-600 dark:text-green-400 flex items-center gap-1 font-medium text-xs">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span> Tersedia
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">Tidak Ada File</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($canManage)
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.internal-informations.edit', $info->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium bg-blue-50 dark:bg-blue-950/30 px-2.5 py-1 rounded-md">Edit</a>

                                    <form action="{{ route('admin.internal-informations.destroy', $info->id) }}" method="POST" onsubmit="return confirm('Apakah anda yakin ingin menghapus permanen data dokumen ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium bg-red-50 dark:bg-red-950/30 px-2.5 py-1 rounded-md">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">Hanya pemilik/admin</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Basis data kosong. Klik tombol 'Tambah Data Baru' untuk mengisi konten.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection