@extends('layouts.app')

@section('title', 'Penyelesaian Course')

@section('content')
<div class="min-h-[75vh] flex flex-col items-center justify-center px-6 gap-6">

    {{-- CATATAN --}}
    <div class="max-w-2xl text-sm text-gray-500 text-center no-print">
        Nama pada sertifikat diambil dari profil akun Anda.
        Untuk melakukan perubahan nama, silakan perbarui data pada menu
        <span class="font-medium text-gray-700">Profil</span>,
        kemudian kembali ke halaman ini.
    </div>

    {{-- =========================
       SERTIFIKAT
    ========================= --}}
    <div class="relative w-full max-w-2xl bg-white border border-gray-200 rounded-2xl
                shadow-[0_20px_60px_-20px_rgba(0,0,0,0.15)]
                px-14 py-16 text-center overflow-hidden print-area">

        {{-- ORNAMEN --}}
        <svg class="absolute -top-24 -right-24 w-80 h-80 opacity-5 text-gray-400"
             viewBox="0 0 1024 1024" fill="currentColor">
            <path d="m512.064 578.368-106.88 152.768a160 160 0 1 1-23.36-78.208
                     L472.96 522.56 196.864 128.256a32 32 0 1 1 52.48-36.736
                     l393.024 561.344a160 160 0 1 1-23.36 78.208
                     l-106.88-152.704z"/>
        </svg>

        <svg class="absolute top-24 left-24 -translate-x-1/2 w-64 h-64 opacity-5 text-gray-400"
             viewBox="0 0 512 512" fill="currentColor">
            <path d="M57.653 512h396.693
                     c-7.07-210.098-120.872-261.389-123.68-304.672
                     c-2.803-43.274 22.467-66.848 33.646-109.41z"/>
        </svg>

        {{-- BADGE --}}
        <div class="relative z-10 mb-6 flex justify-center">
            <div class="w-20 h-20 rounded-full border-4 border-gray-800
                        flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-800" fill="none" stroke="currentColor"
                     stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 3l2.8 5.7 6.2.9-4.5 4.4
                             1.1 6.1L12 17.8 6.4 20.1
                             l1.1-6.1L3 9.6l6.2-.9L12 3z"/>
                </svg>
            </div>
        </div>

        <p class="relative z-10 text-sm tracking-widest text-gray-500 uppercase mb-4">
            Sertifikat Penyelesaian Course
        </p>

        <h1 class="relative z-10 text-4xl font-serif font-semibold text-gray-800 mb-6">
            Diberikan Kepada
        </h1>

        <h2 class="relative z-10 text-3xl font-serif font-bold text-gray-900 mb-8">
            {{ auth()->user()->name }}
        </h2>

        <div class="relative z-10 w-24 h-px bg-gray-300 mx-auto mb-8"></div>

        <p class="relative z-10 text-lg text-gray-600 mb-6">
            Atas keberhasilan dalam menyelesaikan course
        </p>

        <h3 class="relative z-10 text-2xl font-semibold text-gray-900 mb-12">
            {{ $course->title }}
        </h3>

        <div class="relative z-10 flex justify-between text-sm text-gray-500">
            <div>
                <p class="font-medium text-gray-700">{{ now()->format('d F Y') }}</p>
                <p>Tanggal Penyelesaian</p>
            </div>
            <div class="text-right">
                <p class="font-medium text-gray-700">Media Interaktif Perancangan Busana</p>
                <p>Penyelenggara</p>
            </div>
        </div>
    </div>

{{-- AKSI --}}
<div class="flex gap-4 mt-4 no-print">
    @if(isset($path))
        {{-- Jika ini bagian dari path --}}
        <a href="{{ route('home.detail', ['type'=>'path','id'=>$path->id]) }}"
           class="px-6 py-3 rounded-xl border border-gray-300
                  text-gray-700 font-medium hover:bg-gray-100 transition">
            Lanjutkan
        </a>
    @else
        {{-- Jika ini course biasa --}}
        <a href="{{ route('home.detail', ['type'=>'course','id'=>$course->id]) }}"
           class="px-6 py-3 rounded-xl border border-gray-300
                  text-gray-700 font-medium hover:bg-gray-100 transition">
            Kembali ke Detail Course
        </a>
    @endif

    <button onclick="window.print()"
            class="px-6 py-3 rounded-xl bg-gray-900
                   text-white font-medium hover:bg-black transition shadow">
        Unduh Sertifikat
    </button>
</div>


    {{-- =========================
       REKOMENDASI
    ========================= --}}
    <div class="w-full max-w-5xl mt-16 no-print">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
            Rekomendasi Pembelajaran Lanjutan
        </h2>

        {{-- PATH --}}
        @if(!empty($recommendedPaths) && count($recommendedPaths))
        <div class="mb-10">
            <h3 class="text-lg font-medium text-gray-700 mb-4">
                Learning Path yang Direkomendasikan
            </h3>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($recommendedPaths as $path)
                    <a href="{{ route('home.detail', ['type'=>'path','id'=>$path->id]) }}"
                       class="p-6 bg-white border rounded-xl hover:shadow-md transition">
                        <h4 class="font-semibold text-gray-800 mb-2">
                            {{ $path->title }}
                        </h4>
                        <p class="text-sm text-gray-600">
                            {{ Str::limit($path->description, 90) }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- COURSE --}}
        @if(!empty($recommendedCourses) && count($recommendedCourses))
        <div>
            <h3 class="text-lg font-medium text-gray-700 mb-4">
                Course Lainnya yang Mungkin Anda Minati
            </h3>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($recommendedCourses as $item)
                    <a href="{{ route('home.detail', ['type'=>'course','id'=>$item->id]) }}"
                       class="p-6 bg-white border rounded-xl hover:shadow-md transition">
                        <h4 class="font-semibold text-gray-800 mb-2">
                            {{ $item->title }}
                        </h4>
                        <p class="text-sm text-gray-600">
                            {{ Str::limit($item->description, 90) }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>

</div>

{{-- PRINT STYLE --}}
<style>
@media print {
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area { position: absolute; left: 0; top: 0; width: 100%; }
    .no-print { display: none !important; }
}
</style>
@endsection
