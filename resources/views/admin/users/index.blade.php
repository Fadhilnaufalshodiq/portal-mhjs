@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen User & Hak Akses</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola akun admin/staff dan atur izin menu akses mereka.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">person_add</span> Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-slate-800/50 text-xs uppercase font-bold text-gray-500 dark:text-gray-400">
                    <th class="p-4">Nama</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Akses Menu</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="p-4 font-semibold text-gray-900 dark:text-white flex items-center gap-3">
                            <div class="size-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            {{ $user->name }}
                        </td>
                        <td class="p-4 text-gray-600 dark:text-gray-300">{{ $user->email }}</td>
                        <td class="p-4">
                            @if($user->id == 1 || $user->role === 'superadmin')
                                <span class="px-2.5 py-1 rounded bg-purple-100 dark:bg-purple-950/50 text-purple-700 dark:text-purple-300 text-[10px] font-bold uppercase">Akses Penuh (Superadmin)</span>
                            @else
                                <div class="flex flex-wrap gap-1">
                                    @php $perms = $user->permissions ?? []; @endphp
                                    @forelse($perms as $p)
                                        <span class="px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 text-[10px] font-semibold uppercase">{{ $p }}</span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">Tidak ada akses</span>
                                    @endforelse
                                </div>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-gray-100 dark:bg-slate-800 hover:bg-primary hover:text-white rounded-lg transition-all text-gray-600 dark:text-gray-300" title="Edit Akses">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                @if($user->id !== 1)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 dark:bg-red-950/40 hover:bg-red-600 hover:text-white rounded-lg transition-all text-red-600 dark:text-red-400" title="Hapus User">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection