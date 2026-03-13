@extends('layouts.admin')
@section('title','Courses')

@section('content')
<div class="max-w-7xl mx-auto mt-10">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-yellow-600">Courses</h1>

        <a href="{{ route('admin.courses.create') }}">
            <x-primary-button class="bg-yellow-600 hover:bg-yellow-700 text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4"/>
                </svg>
                Add Course
            </x-primary-button>
        </a>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="p-3 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- Courses Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($courses as $course)

        <div class="bg-white shadow-lg rounded-2xl border border-yellow-200 overflow-hidden flex flex-col">

            {{-- Thumbnail --}}
            @if($course->youtubeVideo && $course->youtubeVideo->thumbnail)
                <img src="{{ $course->youtubeVideo->thumbnail }}"
                     alt="{{ $course->title }}"
                     class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                    No Thumbnail
                </div>
            @endif

            <div class="p-5 flex-1 flex flex-col">

                <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $course->title }}</h2>

                <p class="text-gray-600 mb-3 flex-1">
                    {{ Str::limit($course->description, 100) }}
                </p>

                <div class="text-sm text-gray-600 mb-4">
                    <p>Quiz:
                        <span class="font-semibold text-gray-800">
                            {{ $course->quiz->title ?? '-' }}
                        </span>
                    </p>
                </div>

                <a href="{{ $course->youtube_url }}"
                   target="_blank"
                   class="text-yellow-600 font-semibold mb-4 hover:underline">
                    Tonton Video
                </a>

                {{-- Actions --}}
                <div class="mt-auto flex gap-3">

                    {{-- Edit --}}
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="flex-1">
                        <x-primary-button class="w-full bg-yellow-500 hover:bg-yellow-600 text-white">
                            Edit
                        </x-primary-button>
                    </a>

                    {{-- Delete --}}
                    <form action="{{ route('admin.courses.destroy', $course->id) }}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('Hapus course ini?')">
                        @csrf
                        @method('DELETE')

                        <x-primary-button class="w-full bg-red-600 hover:bg-red-700 text-white">
                            Delete
                        </x-primary-button>
                    </form>

                </div>
            </div>

        </div>

        @empty

        <div class="col-span-full text-center py-12 text-gray-500">
            Belum ada course.
        </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $courses->links('pagination::tailwind') }}
    </div>

</div>
@endsection
