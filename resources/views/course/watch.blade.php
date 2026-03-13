@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">

    {{-- Breadcrumb / Back --}}
    <a href="{{ $path
        ? route('home.detail', ['type' => 'path', 'id' => $path->id])
        : route('home.detail', ['type' => 'course', 'id' => $course->id])
    }}" class="inline-flex items-center text-sm text-gray-600 hover:text-yellow-600 transition mb-4 group">
        <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar Course
    </a>

    {{-- Badge --}}
    @if($path)
        <span class="inline-flex items-center gap-2 mb-3 px-4 py-1.5 text-xs font-semibold bg-indigo-100 text-indigo-700 rounded-full">
            Learning Path: {{ $path->title }}
        </span>
    @else
        <span class="inline-flex items-center gap-2 mb-3 px-4 py-1.5 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">
            Course
        </span>
    @endif

    <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">{{ $course->title }}</h1>
    <p class="text-gray-600 flex items-center gap-2 mb-8">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Video Pembelajaran
    </p>

    {{-- Video --}}
    <div class="relative bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 mb-8">
        <div class="relative w-full bg-black" style="padding-top:56.25%;">
            <div id="loadingOverlay" class="absolute inset-0 flex flex-col items-center justify-center bg-white z-10 transition-opacity duration-500">
                <div class="relative">
                    <div class="w-16 h-16 border-4 border-yellow-200 border-t-yellow-600 rounded-full animate-spin"></div>
                    <svg class="w-8 h-8 text-yellow-600 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
                         fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
                <p class="mt-6 text-lg font-medium text-gray-700">Memuat video…</p>
            </div>

            <iframe id="ytPlayer" class="absolute top-0 left-0 w-full h-full"
                    src="https://www.youtube.com/embed/{{ $course->youtubeVideo->youtube_id }}?autoplay=1&mute=1&rel=0&modestbranding=1"
                    frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen>
            </iframe>
        </div>
    </div>

    {{-- Actions --}}
    <div class="grid md:grid-cols-2 gap-6">

        {{-- Tandai selesai --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition">
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Selesai Menonton?</h3>
                    <p class="text-sm text-gray-600 mb-4">Tandai video ini sebagai sudah ditonton</p>

@if($progress?->video_completed)
    <div class="w-full px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl text-center">
        Anda sudah menonton video ini
    </div>
@else
    <form method="POST" action="{{ $path
        ? route('progress.path.course.video', [$path->id, $course->id])
        : route('progress.course.video', $course->id)
    }}">
        @csrf
        <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl shadow transition">
            Tandai Sudah Menonton
        </button>
    </form>
@endif



                </div>
            </div>
        </div>

{{-- Lanjut ke Quiz --}}
@php
    $canTakeQuiz = $progress?->video_completed ?? false;
@endphp
<div class="bg-yellow-600 rounded-2xl shadow-lg p-6 text-white hover:shadow-xl transition">
    <div class="flex gap-4">
        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
            </svg>
        </div>

        <div class="flex-1">
            <h3 class="text-lg font-semibold mb-1">Siap untuk Quiz?</h3>
            <p class="text-sm mb-4">Uji pemahaman Anda dengan quiz</p>

            @if($canTakeQuiz)
                <a href="{{ $path
                    ? route('path.course.quiz', ['path' => $path->id, 'course' => $course->id])
                    : route('course.quiz', $course->id)
                }}" class="w-full inline-flex items-center justify-center px-6 py-3 bg-white text-yellow-700 font-semibold rounded-xl shadow transition">
                    Lanjut ke Quiz
                </a>
            @else
                <button class="w-full px-6 py-3 bg-gray-300 text-gray-500 font-semibold rounded-xl cursor-not-allowed" disabled>
                    Tandai video selesai untuk melanjutkan
                </button>
            @endif
        </div>
    </div>
</div>


    </div>

</div>

<script>
    const iframe = document.getElementById('ytPlayer')
    const overlay = document.getElementById('loadingOverlay')

    iframe.onload = () => {
        setTimeout(() => {
            overlay.style.opacity = '0'
            setTimeout(() => overlay.remove(), 500)
        }, 300)
    }

    setTimeout(() => {
        overlay.style.opacity = '0'
        setTimeout(() => overlay.remove(), 500)
    }, 3000)
</script>
@endsection
