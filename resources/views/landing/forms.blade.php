@extends('layouts.landing')

@section('content')
<main class="flex-1 overflow-x-hidden">
    <div class="max-w-[1280px] mx-auto px-4 md:px-10 lg:px-20 py-8">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-6">
            <div>
                <h1 class="text-[#111418] dark:text-white text-3xl md:text-4xl font-black tracking-tight">
                    Segala Jenis Form
                </h1>
                <p class="text-[#617289] dark:text-[#9ca3af] text-base mt-1">
                    Unduh form pengajuan, administrasi, dan kebutuhan operasional lainnya.
                </p>
            </div>
        </div>

        <form action="{{ route('landing.forms') }}" method="GET"
            class="flex flex-col sm:flex-row gap-4 mb-8">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama form..."
                onchange="this.form.submit()"
                class="flex-1 max-w-sm px-4 py-2 rounded-lg border border-[#dbe0e6] dark:border-[#374151] bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white text-sm">

            <select name="category" onchange="this.form.submit()"
                class="w-full sm:w-60 px-3 py-2 rounded-lg border border-[#dbe0e6] dark:border-[#374151] bg-white dark:bg-[#1a2632] text-[#111418] dark:text-white text-sm">
                <option value="all" {{ request('category', 'all') == 'all' ? 'selected' : '' }}>Semua Kategori Form</option>
                <option value="Form Pengajuan" {{ request('category') == 'Form Pengajuan' ? 'selected' : '' }}>Form Pengajuan</option>
                <option value="Form Operasional & HR" {{ request('category') == 'Form Operasional & HR' ? 'selected' : '' }}>Form Operasional & HR</option>
                <option value="Form Lainnya" {{ request('category') == 'Form Lainnya' ? 'selected' : '' }}>Form Lainnya</option>
            </select>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($forms as $form)
                <div class="bg-white dark:bg-[#1a2632] rounded-xl border border-slate-200/80 dark:border-slate-800 p-5 flex flex-col justify-between gap-4 shadow-sm">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider mb-2">
                            {{ $form->category ?? 'Form' }}
                        </span>
                        <h2 class="text-lg font-bold text-[#111418] dark:text-white mb-1">
                            {{ $form->title }}
                        </h2>
                        <p class="text-sm text-[#617289] dark:text-gray-400 line-clamp-2">
                            {{ $form->description ?? 'Dokumen formulir resmi untuk diunduh dan diisi.' }}
                        </p>
                    </div>

                    <a href="{{ route('landing.forms.download', $form->id) }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold hover:bg-primary-hover transition-colors">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Download Form
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-[#617289] dark:text-gray-400">
                    Belum ada file form tersedia.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $forms->links() }}
        </div>
    </div>
</main>
@endsection