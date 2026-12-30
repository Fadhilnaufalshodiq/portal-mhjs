@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit User: {{ $user->name }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui informasi akun dan hak akses menu.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-semibold hover:bg-gray-300 transition-all">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 rounded-xl text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6 mb-8">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-slate-800 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-primary focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-slate-800 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-primary focus:outline-none">
            </div>

            <!-- TOGGLE HAK AKSES MENU -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hak Akses Menu:</label>
                <div class="space-y-3 bg-gray-50 dark:bg-slate-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                    
                    @php $userPerms = $user->permissions ?? []; @endphp

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="dashboard" {{ in_array('dashboard', $userPerms) ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-gray-300">
                        <span class="text-gray-800 dark:text-gray-200 text-sm font-semibold">Dashboard</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="panduan" {{ in_array('panduan', $userPerms) ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-gray-300">
                        <span class="text-gray-800 dark:text-gray-200 text-sm font-semibold">Panduan IM (Upload, Edit, Delete)</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="berita" {{ in_array('berita', $userPerms) ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-gray-300">
                        <span class="text-gray-800 dark:text-gray-200 text-sm font-semibold">Berita & Pengumuman</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="galeri" {{ in_array('galeri', $userPerms) ? 'checked' : '' }} class="w-4 h-4 text-primary rounded border-gray-300">
                        <span class="text-gray-800 dark:text-gray-200 text-sm font-semibold">Portal Departemen</span>
                    </label>

                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- FORM TERPISAH UNTUK RESET PASSWORD -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Reset Password User</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Gunakan form ini jika user lupa password lama mereka.</p>

        <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password Baru</label>
                <input type="password" name="password" placeholder="Masukkan password baru minimal 6 karakter" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-slate-800 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2 bg-amber-600 text-white rounded-xl text-sm font-semibold hover:bg-amber-700 transition-all shadow-sm">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection