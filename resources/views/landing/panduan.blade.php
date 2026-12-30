@extends('layouts.landing')

@section('content')
<main class="flex-1 overflow-x-hidden min-h-screen py-10 bg-slate-50 text-slate-900">
    <div class="max-w-[1280px] mx-auto px-4 md:px-10 lg:px-20">

        <!-- Header Halaman + Search Kapsul Ringkas -->
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 border-b border-slate-200 pb-7 mb-8">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold tracking-wide mb-3 border border-blue-200/70">
                    <span class="material-symbols-outlined text-[15px]">local_library</span>
                    <span>Pusat Informasi Internal & Panduan</span>
                </div>
                <h1 class="text-slate-900 text-3xl md:text-4xl font-extrabold tracking-tight leading-tight">
                    
                </h1>
                <p class="text-slate-600 text-sm md:text-base mt-2 max-w-2xl leading-relaxed">
                    Telusuri koleksi panduan kerja operasional (SOP) dan berkas memo resmi internal Mayapada Hospital Jakarta Selatan.
                </p>
            </div>

            <!-- Bar Pencarian Ringkas + Filter (filter_alt) -->
            <!-- Bar Pencarian Ringkas + Filter (filter_alt) -->
            <form id="panduanSearchForm"
                action="{{ route('landing.panduan') }}"
                method="GET"
                style="height: 44px; max-width: 400px; width: 100%;"
                class="relative flex items-center rounded-full border border-slate-300 bg-white shadow-xs pl-4 pr-1.5 shrink-0 focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition">

                <input name="search"
                    value="{{ request('search') }}"
                    type="text"
                    placeholder="Cari judul dokumen..."
                    class="flex-1 min-w-0 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none pr-2" />

                <input type="hidden" name="type" id="filterTypeInput" value="{{ request('type') }}">

                @if(request('search') || request('type'))
                    <a href="{{ route('landing.panduan') }}"
                    title="Reset pencarian & filter"
                    style="width: 28px; height: 28px;"
                    class="inline-flex items-center justify-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition mr-1 shrink-0">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </a>
                @endif

                <!-- Tombol Filter (filter_alt) dengan Pilihan Kategori -->
                <div class="relative shrink-0 mr-1">
                    <button type="button"
                            id="filterAltBtn"
                            onclick="toggleFilterAltMenu()"
                            title="Filter Koleksi"
                            style="width: 32px; height: 32px;"
                            class="inline-flex items-center justify-center rounded-full transition cursor-pointer {{ request('type') ? 'text-blue-600 bg-blue-50 border border-blue-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                    </button>

                    <div id="filterAltMenu"
                        style="min-width: 195px; top: 42px; right: 0px;"
                        class="hidden absolute z-50 rounded-2xl border border-slate-200 bg-white shadow-xl py-2 text-sm">
                        <div style="white-space: nowrap;"
                            class="px-4 py-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                            Filter Koleksi
                        </div>

                        <button type="button"
                                onclick="pilihFilterKoleksi('')"
                                style="white-space: nowrap;"
                                class="w-full text-left px-4 py-2 hover:bg-slate-50 flex items-center justify-between gap-3 {{ request('type') == '' ? 'font-semibold text-blue-600 bg-blue-50/70' : 'text-slate-700' }} cursor-pointer transition">
                            <span>Semua Koleksi</span>
                            @if(request('type') == '')
                                <span class="material-symbols-outlined text-[16px] shrink-0">check</span>
                            @endif
                        </button>

                        <button type="button"
                                onclick="pilihFilterKoleksi('tutorial')"
                                style="white-space: nowrap;"
                                class="w-full text-left px-4 py-2 hover:bg-slate-50 flex items-center justify-between gap-3 {{ request('type') == 'tutorial' ? 'font-semibold text-blue-600 bg-blue-50/70' : 'text-slate-700' }} cursor-pointer transition">
                            <span>Tutorial SOP</span>
                            @if(request('type') == 'tutorial')
                                <span class="material-symbols-outlined text-[16px] shrink-0">check</span>
                            @endif
                        </button>

                        <button type="button"
                                onclick="pilihFilterKoleksi('memo')"
                                style="white-space: nowrap;"
                                class="w-full text-left px-4 py-2 hover:bg-slate-50 flex items-center justify-between gap-3 {{ request('type') == 'memo' ? 'font-semibold text-blue-600 bg-blue-50/70' : 'text-slate-700' }} cursor-pointer transition">
                            <span>Internal Memo</span>
                            @if(request('type') == 'memo')
                                <span class="material-symbols-outlined text-[16px] shrink-0">check</span>
                            @endif
                        </button>
                    </div>
                </div>

                <!-- Tombol Search 
                <button type="submit"
                        title="Cari"
                        style="width: 32px; height: 32px; background-color: #2563eb;"
                        class="inline-flex items-center justify-center rounded-full hover:opacity-90 text-white shrink-0 transition cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                </button>-->
            </form>
        </div>

        <!-- Koleksi Dokumen -->
        @php
            $allItems = collect();
            if (isset($tutorials)) {
                foreach ($tutorials as $t) {
                    $t->item_type = 'tutorial';
                    $allItems->push($t);
                }
            }
            if (isset($memos)) {
                foreach ($memos as $m) {
                    $m->item_type = 'memo';
                    $allItems->push($m);
                }
            }
        @endphp

        @if($allItems->isEmpty())
            <div class="text-center py-20 px-6 bg-white rounded-2xl border border-dashed border-slate-300 mb-12">
                <span class="material-symbols-outlined text-6xl text-slate-300 mb-3">menu_book</span>
                <h3 class="text-xl font-bold text-slate-900 mb-1">Koleksi dokumen tidak ditemukan</h3>
                <p class="text-slate-500 text-sm max-w-md mx-auto">
                    Coba ubah kata kunci pencarian atau pilih kategori koleksi yang berbeda melalui tombol filter.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($allItems as $index => $item)
                    @php
                        $isTutorial = $item->item_type === 'tutorial';
                        $url = $item->attachment_url ? route('landing.view-internal-pdf', $item->id) : '#';
                        $bannerBg = $isTutorial
                            ? 'linear-gradient(135deg, #2563eb 0%, #0284c7 100%)'
                            : 'linear-gradient(135deg, #d97706 0%, #ea580c 100%)';
                    @endphp

                    <article class="group bg-white rounded-2xl border border-slate-200 hover:border-blue-300 shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between overflow-hidden">

                        <!-- Banner Cover Mini di Bagian Atas Kartu -->
                        <div style="background: {{ $bannerBg }}; height: 112px;"
                             class="relative w-full overflow-hidden p-4 flex flex-col justify-between text-white">
                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-slate-900 text-[11px] font-bold tracking-wide shadow-2xs">
                                    <span class="material-symbols-outlined text-[14px] {{ $isTutorial ? 'text-blue-600' : 'text-amber-600' }}">
                                        {{ $isTutorial ? 'menu_book' : 'description' }}
                                    </span>
                                    {{ $isTutorial ? 'Tutorial SOP' : 'Internal Memo' }}
                                </span>

                                <span class="text-xs font-mono font-semibold text-white bg-black/20 px-2.5 py-0.5 rounded-full">
                                    #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <div class="relative z-10 inline-flex items-center gap-1 text-xs font-medium text-white">
                                <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                                <span>Terbit: {{ $item->created_at->format('d M Y') }}</span>
                            </div>
                        </div>

                        <!-- Konten Katalog -->
                        <div class="p-5 flex-1 flex flex-col bg-white">
                            <h2 class="text-slate-900 text-lg font-bold leading-snug line-clamp-2 mb-2 group-hover:text-blue-600 transition-colors">
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                                    {{ $item->title }}
                                </a>
                            </h2>

                            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-3 flex-1">
                                {{ $item->content ? Str::limit(strip_tags($item->content), 130) : 'Dokumen panduan dan informasi resmi internal rumah sakit.' }}
                            </p>
                        </div>

                        <!-- Footer Kartu Gaya Lembar Baca -->
                        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                <span class="material-symbols-outlined text-[17px] text-rose-600">picture_as_pdf</span>
                                {{ $item->attachment_url ? 'Berkas PDF' : 'Belum ada file' }}
                            </span>

                            @if($item->attachment_url)
                                <a href="{{ $url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline">
                                    Baca Dokumen
                                    <span class="material-symbols-outlined text-[16px] transition-transform group-hover:translate-x-0.5">arrow_forward</span>
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Tidak tersedia</span>
                            @endif
                        </div>

                    </article>
                @endforeach
            </div>
        @endif

    </div>
</main>

<script>
    function toggleFilterAltMenu() {
        const menu = document.getElementById('filterAltMenu');
        menu.classList.toggle('hidden');
    }

    function pilihFilterKoleksi(val) {
        document.getElementById('filterTypeInput').value = val;
        document.getElementById('panduanSearchForm').submit();
    }

    document.addEventListener('click', function(e) {
        const menu = document.getElementById('filterAltMenu');
        const btn = document.getElementById('filterAltBtn');
        if (menu && !menu.contains(e.target) && btn && !btn.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>
@endsection