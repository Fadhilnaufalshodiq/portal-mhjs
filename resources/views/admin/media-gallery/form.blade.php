@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2">
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal flex items-center gap-1" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <a class="text-slate-500 hover:text-primary dark:text-slate-400 text-sm font-medium leading-normal" href="{{ route('admin.media-galleries.index') }}">Portal Departement</a>
        <span class="material-symbols-outlined text-slate-500 dark:text-slate-500 text-[16px]">chevron_right</span>
        <span class="text-slate-900 dark:text-white text-sm font-medium leading-normal">{{ isset($gallery) ? 'Edit Foto' : 'Tambah Foto' }}</span>
    </div>

    <!-- Page Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-bold leading-tight tracking-tight">{{ isset($gallery) ? 'Edit Foto' : 'Tambah Foto' }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">
                {{ isset($gallery) ? 'Perbarui informasi foto.' : 'Tambahkan Link Portal Departement.' }}
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <strong class="font-bold">Ada kesalahan!</strong>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($gallery) ? route('admin.media-galleries.update', $gallery->id) : route('admin.media-galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($gallery))
            @method('PUT')
        @endif
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <!-- Main Info -->
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-6">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Judul Portal
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $gallery->title ?? '') }}"
                            class="w-full rounded-lg border"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="w-full rounded-lg border">{{ old('description', $gallery->description ?? '') }}</textarea>
                    </div>

                    {{-- LINK PORTAL --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Jenis Portal
                        </label>

                        <select
                            id="portal_type"
                            name="portal_type"
                            class="w-full rounded-lg border">
                            <option value="link"
                                {{ old('file_pdf', $gallery->file_pdf ?? '') ? '' : 'selected' }}>
                                Link Website
                            </option>

                            <option value="pdf"
                                {{ old('file_pdf', $gallery->file_pdf ?? '') ? 'selected' : '' }}>
                                Dokumen PDF
                            </option>
                        </select>
                    </div>

                    <div id="linkField">
                        <label class="block text-sm font-semibold mb-2">
                            Link Portal
                        </label>

                        <input
                            type="url"
                            name="link"
                            value="{{ old('link',$gallery->link ?? '') }}"
                            class="w-full rounded-lg border">
                    </div>

                    <div id="pdfField">
                        <label class="block text-sm font-semibold mb-2">
                            Upload PDF
                        </label>

                        <input
                            type="file"
                            name="file_pdf"
                            accept=".pdf"
                            class="w-full">

                        @if(isset($gallery) && $gallery->file_pdf)
                             <div class="mt-2">
                                <a href="{{ asset($gallery->file_pdf) }}"
                                target="_blank"
                                class="text-blue-600 underline">
                                Lihat PDF yang tersimpan
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- PDF KHUSUS PATIENT SAFETY 
                    <div id="pdfField" style="display:none">

                        <label class="block text-sm font-semibold mb-2">
                            Upload PDF
                        </label>

                        @if(isset($gallery) && $gallery->file_pdf)
                            <div class="mb-2 text-green-600">
                                PDF sudah tersedia
                            </div>
                        @endif

                        <input
                            type="file"
                            name="file_pdf"
                            accept=".pdf"
                            class="w-full rounded-lg border">

                        <small>Format PDF maksimal 10MB</small>

                    </div>

                </div>
            </div>--}}

            <!-- Right Column -->
            <div class="flex flex-col gap-6">
                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-5">
                    <h3 class="font-bold text-slate-900 dark:text-white">Pengaturan</h3>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Kategori
                        </label>

                        @php
                            $categories = [
                                'Medical Operations',
                                'Nursing',
                                'Patient Safety QR',
                                'Internal Audit',
                                'Emergency & Critical',
                                'Medical Outpatient',
                                'Medical Check Up',
                                'Patient Doctor Service',
                                'Nuclear Medicine',
                                'Laboratory',
                                'Radiology',
                                'Medical Rehabilitation',
                                'Pharmacy',
                                'Medical Record',
                                'Nutrition & Dietetics',
                                'Manager On Duty & BMO',
                                'Clinical Research',
                                'Hospital Information System',
                                'Purchasing',
                                'Patient Relation',
                                'Customer Care',
                                'IT Support',
                                'Human Capital',
                                'Training & Education Center',
                                'Legal',
                                'Business Office',
                                'Commercial',
                                'FMS & GA',
                            ];
                        @endphp

                        <select name="category"
                            class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">

                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ old('category', $gallery->category ?? '') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">Tanggal Kegiatan</label>
                        <input type="date" name="event_date" value="{{ old('event_date', isset($gallery) && $gallery->event_date ? $gallery->event_date->format('Y-m-d') : date('Y-m-d')) }}" class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-primary focus:border-primary">
                    </div>
                </div>

                <div class="bg-white dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm p-6 flex flex-col gap-4">

                    <h3 class="font-bold text-slate-900 dark:text-white">
                        Gambar Thumbnail
                    </h3>

                     @if(isset($gallery) && $gallery->image_url)
                        <img
                            src="{{ asset($gallery->image_url) }}"
                            class="w-full rounded-lg">
                    @endif

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        class="w-full">

                    <p class="text-xs">
                        JPG / PNG maksimal 2MB
                    </p>

                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.media-galleries.index') }}" class="flex-1 py-2 px-4 border border-slate-300 dark:border-slate-600 rounded-lg text-center text-slate-700 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Batal</a>
                    <button type="submit" class="flex-1 py-2 px-4 bg-primary text-white rounded-lg font-medium hover:bg-primary-hover transition-colors shadow-sm">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const type = document.getElementById('portal_type');
    const link = document.getElementById('linkField');
    const pdf  = document.getElementById('pdfField');

    function toggle() {

        if (type.value === 'pdf') {
            pdf.style.display = 'block';
            link.style.display = 'none';
        } else {
            pdf.style.display = 'none';
            link.style.display = 'block';
        }

    }

    toggle();

    type.addEventListener('change', toggle);

});

</script>
@endsection
