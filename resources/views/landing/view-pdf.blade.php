@extends('layouts.landing')

@section('content')

<div class="max-w-7xl mx-auto py-6 px-6">

    <div class="bg-white rounded-xl shadow-lg">

        <div class="border-b p-5 flex justify-between items-center">

            <div>
                <h2 class="text-2xl font-bold">
                    {{ $gallery->title }}
                </h2>

                <p class="text-gray-500">
                    {{ $gallery->category }}
                </p>
            </div>

            <a href="{{ route('landing.gallery') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                Kembali
            </a>

        </div>

        <iframe
            src="{{ asset($gallery->file_pdf) }}"
            width="100%"
            height="900"
            style="border:none;">
        </iframe>

    </div>

</div>

@endsection