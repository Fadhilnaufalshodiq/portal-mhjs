@extends('layouts.landing')

@section('content')
@php
    $currentTower      = request('tower', 'all');
    $currentDepartment = request('department', 'all');
    $currentFloor      = request('floor', 'all');
    $currentArea       = request('area_name', '');
    $currentExt        = request('extension_number', '');
    $currentSearch     = request('search', '');
    $currentSort       = request('sort', 'id');
    $currentDir        = request('dir', 'asc');

    $isFiltered = ($currentTower !== 'all' && $currentTower !== '')
        || ($currentDepartment !== 'all' && $currentDepartment !== '')
        || ($currentFloor !== 'all' && $currentFloor !== '')
        || $currentArea !== ''
        || $currentExt !== ''
        || $currentSearch !== '';

    $sortUrl = function ($col) use ($currentSort, $currentDir, $currentTower, $currentDepartment, $currentFloor, $currentArea, $currentExt, $currentSearch) {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('landing.telepon', array_filter([
            'tower'            => ($currentTower !== 'all' && $currentTower !== '') ? $currentTower : null,
            'department'       => ($currentDepartment !== 'all' && $currentDepartment !== '') ? $currentDepartment : null,
            'floor'            => ($currentFloor !== 'all' && $currentFloor !== '') ? $currentFloor : null,
            'area_name'        => $currentArea !== '' ? $currentArea : null,
            'extension_number' => $currentExt !== '' ? $currentExt : null,
            'search'           => $currentSearch !== '' ? $currentSearch : null,
            'sort'             => $col,
            'dir'              => $nextDir,
        ]));
    };

    $sortIcon = function ($col) use ($currentSort, $currentDir) {
        if ($currentSort !== $col) return 'unfold_more';
        return $currentDir === 'asc' ? 'keyboard_arrow_up' : 'keyboard_arrow_down';
    };
@endphp

<main class="flex-1 bg-slate-50/70 dark:bg-background-dark py-6 md:py-8 px-4 md:px-10">
    <div class="max-w-[1280px] mx-auto">
        <!-- Card Utama -->
        <div class="bg-white dark:bg-[#1a2632] rounded-2xl border-2 border-emerald-600 dark:border-emerald-500 shadow-[0_8px_24px_rgba(0,0,0,0.06)] p-6 md:p-8">
            
            <!-- Judul, Pencarian Global & Tombol Reset -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-slate-800 border border-emerald-200 dark:border-slate-600 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
                        <span class="material-symbols-outlined text-[22px]">call</span>
                    </div>
                    <div>
                        <h1 class="text-[#111418] dark:text-white text-2xl md:text-[28px] font-bold tracking-tight leading-tight">
                            Daftar Telepon
                        </h1>
                        <p class="text-[#617289] dark:text-gray-300 text-xs md:text-sm mt-0.5">
                            Berikut list Extension yang tersedia di MHJS
                        </p>
                    </div>
                </div>

                <!-- Form Pencarian Global + Reset -->
                <form id="filterTeleponForm" action="{{ route('landing.telepon') }}" method="GET"
                    class="flex flex-wrap items-center gap-2">
                    @if($currentSort !== 'id')
                        <input type="hidden" name="sort" value="{{ $currentSort }}">
                    @endif
                    @if($currentDir !== 'asc')
                        <input type="hidden" name="dir" value="{{ $currentDir }}">
                    @endif

                    <div class="flex items-center gap-2">
                        <label for="searchTelepon" class="text-xs md:text-sm text-[#111418] dark:text-gray-200 font-medium whitespace-nowrap">
                            Cari:
                        </label>
                        <input id="searchTelepon" type="text" name="search" value="{{ $currentSearch }}"
                            placeholder="Cari semua kolom..."
                            oninput="submitTeleponSearch(this)"
                            class="w-48 sm:w-60 h-9 px-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1e293b] text-[#111418] dark:text-white placeholder:text-slate-400 text-xs md:text-sm focus:outline-none focus:border-blue-500" />
                    </div>

                    @if($isFiltered)
                        <a href="{{ route('landing.telepon') }}"
                            class="inline-flex items-center gap-1 px-3 h-9 rounded-lg border border-red-200 dark:border-red-700 bg-red-50 dark:bg-red-900/50 text-red-600 dark:text-red-200 text-xs md:text-sm font-semibold hover:bg-red-100 dark:hover:bg-red-800/60 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <!-- Baris Judul Kolom & Sorting -->
                        <tr class="bg-gradient-to-r from-[#1f6f54] via-[#1b5e8a] to-[#1a49b8] text-white">
                            <th class="py-2.5 px-3.5 font-semibold w-14">
                                <a href="{{ $sortUrl('id') }}" class="flex items-center justify-between gap-1">
                                    <span>No</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'id' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('id') }}
                                    </span>
                                </a>
                            </th>
                            <th class="py-2.5 px-3.5 font-semibold">
                                <a href="{{ $sortUrl('department') }}" class="flex items-center justify-between gap-2">
                                    <span>Departemen</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'department' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('department') }}
                                    </span>
                                </a>
                            </th>
                            <th class="py-2.5 px-3.5 font-semibold">
                                <a href="{{ $sortUrl('area_name') }}" class="flex items-center justify-between gap-2">
                                    <span>Nama Area</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'area_name' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('area_name') }}
                                    </span>
                                </a>
                            </th>
                            <th class="py-2.5 px-3.5 font-semibold">
                                <a href="{{ $sortUrl('floor') }}" class="flex items-center justify-between gap-1">
                                    <span>Lantai</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'floor' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('floor') }}
                                    </span>
                                </a>
                            </th>
                            <th class="py-2.5 px-3.5 font-semibold">
                                <a href="{{ $sortUrl('tower') }}" class="flex items-center justify-between gap-1">
                                    <span>Tower</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'tower' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('tower') }}
                                    </span>
                                </a>
                            </th>
                            <th class="py-2.5 px-3.5 font-semibold">
                                <a href="{{ $sortUrl('extension_number') }}" class="flex items-center justify-between gap-2">
                                    <span>Nomor Extension</span>
                                    <span class="material-symbols-outlined text-[15px] {{ $currentSort === 'extension_number' ? 'opacity-100' : 'opacity-75' }}">
                                        {{ $sortIcon('extension_number') }}
                                    </span>
                                </a>
                            </th>
                        </tr>

                        <!-- Baris Filter Masing-Masing Header -->
                        <tr class="bg-slate-100 dark:bg-[#1e293b] border-b border-slate-200 dark:border-slate-700">
                            <th class="py-2 px-3.5 text-slate-400 text-xs font-normal">#</th>
                            <th class="py-2 px-2.5">
                                <select name="department" form="filterTeleponForm" onchange="document.getElementById('filterTeleponForm').submit()"
                                    class="w-full min-w-[130px] h-8 px-2.5 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white text-xs focus:outline-none focus:border-blue-500">
                                    <option value="all">Semua Dept</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}" {{ (string)$currentDepartment === (string)$dept ? 'selected' : '' }}>
                                            {{ $dept }}
                                        </option>
                                    @endforeach
                                </select>
                            </th>
                            <th class="py-2 px-2.5">
                                <input id="filterArea" type="text" name="area_name" form="filterTeleponForm" value="{{ $currentArea }}"
                                    placeholder="Cari area..."
                                    oninput="submitTeleponSearch(this)"
                                    class="w-full min-w-[120px] h-8 px-2.5 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white placeholder:text-slate-400 text-xs focus:outline-none focus:border-blue-500" />
                            </th>
                            <th class="py-2 px-2.5">
                                <select name="floor" form="filterTeleponForm" onchange="document.getElementById('filterTeleponForm').submit()"
                                    class="w-full min-w-[100px] h-8 px-2.5 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white text-xs focus:outline-none focus:border-blue-500">
                                    <option value="all">Semua Lantai</option>
                                    @foreach($floors as $fl)
                                        <option value="{{ $fl }}" {{ (string)$currentFloor === (string)$fl ? 'selected' : '' }}>
                                            {{ $fl }}
                                        </option>
                                    @endforeach
                                </select>
                            </th>
                            <th class="py-2 px-2.5">
                                <select name="tower" form="filterTeleponForm" onchange="document.getElementById('filterTeleponForm').submit()"
                                    class="w-full min-w-[105px] h-8 px-2.5 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white text-xs focus:outline-none focus:border-blue-500">
                                    <option value="all">Semua Tower</option>
                                    @foreach($towers as $tw)
                                        <option value="{{ $tw }}" {{ (string)$currentTower === (string)$tw ? 'selected' : '' }}>
                                            {{ $tw }}
                                        </option>
                                    @endforeach
                                </select>
                            </th>
                            <th class="py-2 px-2.5">
                                <input id="filterExt" type="text" name="extension_number" form="filterTeleponForm" value="{{ $currentExt }}"
                                    placeholder="Cari ext..."
                                    oninput="submitTeleponSearch(this)"
                                    class="w-full min-w-[105px] h-8 px-2.5 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white placeholder:text-slate-400 text-xs focus:outline-none focus:border-blue-500" />
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700/80 bg-white dark:bg-[#1a2632] text-[#111418] dark:text-gray-100">
                        @forelse($extensions as $index => $item)
                            <tr class="bg-white dark:bg-[#1a2632] hover:bg-slate-50 dark:hover:bg-slate-800/70 transition-colors">
                                <td class="py-2.5 px-3.5 text-slate-500 dark:text-slate-400">{{ $extensions->firstItem() + $index }}</td>
                                <td class="py-2.5 px-3.5 font-semibold text-slate-900 dark:text-white">{{ $item->department }}</td>
                                <td class="py-2.5 px-3.5 text-slate-700 dark:text-gray-200">{{ $item->area_name }}</td>
                                <td class="py-2.5 px-3.5">
                                    @if($item->floor)
                                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-white text-xs font-medium">
                                            {{ $item->floor }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3.5">
                                    @if($item->tower)
                                        <span class="inline-block px-2 py-0.5 rounded bg-blue-50 dark:bg-slate-700 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-slate-600 text-xs font-semibold">
                                            {{ $item->tower }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-50 dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-600 font-bold text-xs md:text-sm">
                                        <span class="material-symbols-outlined text-[14px]">phone_in_talk</span>
                                        {{ $item->extension_number }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-4 text-center text-[#617289] dark:text-gray-300">
                                    Tidak ada data extension ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Info Jumlah Data & Pagination -->
            <div class="mt-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs md:text-sm text-[#617289] dark:text-gray-300">
                <div>
                    @if($extensions->total() > 0)
                        Menampilkan {{ $extensions->firstItem() }} - {{ $extensions->lastItem() }} dari {{ $extensions->total() }} data
                    @else
                        Menampilkan 0 data
                    @endif
                </div>

                @if($extensions->hasPages())
                    <div class="flex items-center gap-1 flex-wrap">
                        @if($extensions->onFirstPage())
                            <span class="px-2.5 py-1 text-slate-400 dark:text-slate-500 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $extensions->previousPageUrl() }}"
                                class="px-2.5 py-1 text-slate-700 dark:text-gray-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-[4px]">
                                Sebelumnya
                            </a>
                        @endif

                        @foreach($extensions->getUrlRange(1, $extensions->lastPage()) as $page => $url)
                            @if($page == $extensions->currentPage())
                                <span class="px-2.5 py-1 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-[#111418] dark:text-white font-medium rounded-[4px]">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-2.5 py-1 text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-[4px]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if($extensions->hasMorePages())
                            <a href="{{ $extensions->nextPageUrl() }}"
                                class="px-2.5 py-1 text-slate-700 dark:text-gray-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-[4px]">
                                Berikutnya
                            </a>
                        @else
                            <span class="px-2.5 py-1 text-slate-400 dark:text-slate-500 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

<script>
    function submitTeleponSearch(el) {
        sessionStorage.setItem('telepon_active_input', el.id);
        clearTimeout(window.teleponSearchTimer);
        window.teleponSearchTimer = setTimeout(() => {
            document.getElementById('filterTeleponForm').submit();
        }, 400);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const activeId = sessionStorage.getItem('telepon_active_input');
        if (activeId) {
            const input = document.getElementById(activeId);
            if (input) {
                input.focus();
                const len = input.value.length;
                input.setSelectionRange(len, len);
            }
            sessionStorage.removeItem('telepon_active_input');
        }
    });
</script>
@endsection
