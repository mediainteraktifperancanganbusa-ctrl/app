@extends('layouts.admin')
@section('title','Add Course')

@section('content')
<div class="max-w-3xl mx-auto mt-10">

    <div class="bg-white border border-gray-200 rounded-2xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Add Course</h1>

            <a href="{{ route('admin.courses.index') }}">
                <x-primary-button class="bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Back
                </x-primary-button>
            </a>
        </div>

        {{-- Form --}}
        <form action="{{ route('admin.courses.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Title --}}
            <div class="border border-gray-200 rounded-xl p-5">
                <label class="block mb-2 font-semibold text-gray-700">Title</label>

                <input type="text" name="title"
                    value="{{ old('title') }}"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 transition">

                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="border border-gray-200 rounded-xl p-5">
                <label class="block mb-2 font-semibold text-gray-700">Description</label>

                <textarea name="description" rows="4"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 transition">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- YouTube Video --}}
            <div class="border border-gray-200 rounded-xl p-5">
                <label class="block mb-2 font-semibold text-gray-700">YouTube Video</label>

                <select name="youtube_id"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 transition">
                    <option value="">-- Pilih Video --</option>

                    @foreach($videos as $video)
                        <option value="{{ $video->id }}"
                            {{ old('youtube_id') == $video->id ? 'selected' : '' }}
                            @if($video->is_used) disabled class="bg-gray-100 text-gray-400" @endif>
                            {{ $video->title }}
                            @if($video->is_used) — (Sudah digunakan) @endif
                        </option>
                    @endforeach
                </select>

                @error('youtube_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Quiz --}}
            <div class="border border-gray-200 rounded-xl p-5">
                <label class="block mb-2 font-semibold text-gray-700">Quiz</label>

                <select name="quiz_id"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 transition">
                    <option value="">-- Pilih Quiz --</option>

                    @foreach($quizzes as $quiz)
                        <option value="{{ $quiz->id }}"
                            {{ old('quiz_id') == $quiz->id ? 'selected' : '' }}
                            @if($quiz->is_used) disabled class="bg-gray-100 text-gray-400" @endif>
                            {{ $quiz->title }}
                            @if($quiz->is_used) — (Sudah digunakan) @endif
                        </option>
                    @endforeach
                </select>

                @error('quiz_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="pt-2 flex justify-end">
                <x-primary-button class="bg-yellow-600 hover:bg-yellow-700">
                    Simpan Course
                </x-primary-button>
            </div>

        </form>
    </div>

</div>
@endsection
