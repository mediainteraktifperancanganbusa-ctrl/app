@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div
    x-data="searchFilter()"
    class="max-w-7xl mx-auto px-6 py-12"
>

    {{-- ================= HEADER ================= --}}
    <div class="mb-12">
        <h1 class="text-4xl font-extrabold text-gray-900">
            Daftar Course
        </h1>
        <p class="mt-2 text-gray-600 max-w-2xl">
            Pilih course perancangan busana yang sesuai dengan kebutuhan dan tingkat kemampuan Anda.
        </p>

        {{-- Search --}}
        <div class="relative mt-6 max-w-xl">
            <div class="absolute inset-0 bg-white/70 backdrop-blur-xl rounded-2xl shadow-md"></div>

            <input
                type="text"
                placeholder="Cari course..."
                x-model="search"
                class="
                    relative w-full px-6 py-4
                    rounded-2xl
                    border border-gray-200
                    text-gray-800
                    placeholder-gray-500
                    focus:outline-none
                    focus:ring-2 focus:ring-yellow-600
                "
            >

            <svg
                class="absolute right-5 top-1/2 -translate-y-1/2 h-6 w-6 text-yellow-700 opacity-80"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"
                />
            </svg>
        </div>
    </div>

    {{-- ================= COURSE CARDS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

        @foreach ($courses as $course)
            <a
                x-show="match('{{ strtolower($course->title) }} {{ strtolower($course->description) }}')"
                href="{{ route('home.detail', ['type' => 'course', 'id' => $course->id]) }}"

                class="
                    group relative flex flex-col
                    p-7 bg-white rounded-3xl
                    border border-gray-100
                    shadow-[0_8px_30px_rgba(0,0,0,0.06)]
                    transition-all duration-300
                    hover:-translate-y-1 hover:scale-[1.02]
                    hover:shadow-[0_12px_45px_rgba(0,0,0,0.12)]
                "
            >

                {{-- Badge --}}
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                    Course
                </span>

                {{-- Title --}}
                <h3 class="mt-4 text-xl font-bold text-gray-900 group-hover:text-yellow-700 transition">
                    {{ $course->title }}
                </h3>

                {{-- Description --}}
                <p class="mt-3 text-sm text-gray-600 line-clamp-4 leading-relaxed">
                    {{ $course->description }}
                </p>

                {{-- CTA --}}
                <span class="mt-auto ml-auto text-sm font-medium text-yellow-700 group-hover:underline">
                    Lihat Detail
                </span>

                {{-- Decoration --}}
                <div class="absolute top-0 right-0 w-36 h-36 bg-yellow-100/10 rounded-full -z-10"></div>
            </a>
        @endforeach

    </div>

    {{-- ================= PAGINATION ================= --}}
    <div class="mt-14">
        {{ $courses->links() }}
    </div>

</div>

{{-- ================= SCRIPT ================= --}}
<script>
    function searchFilter() {
        return {
            search: '',
            match(text) {
                return text.toLowerCase().includes(this.search.toLowerCase())
            }
        }
    }
</script>

@endsection
