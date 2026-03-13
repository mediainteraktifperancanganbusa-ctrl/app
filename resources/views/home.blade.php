@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div 
    x-data="searchFilter()" 
    class="max-w-7xl mx-auto px-6 py-12"
>

    {{-- ================= HERO ================= --}}
    <section class="relative mb-8 overflow-hidden rounded-[3rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)]">

        {{-- Background --}}
        <div class="absolute inset-0 bg-gray-700"></div>

        {{-- Pattern --}}
        <div 
            class="absolute inset-0 opacity-15"
            style="
                background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0);
                background-size: 45px 45px;
            "
        ></div>

        {{-- Glow --}}
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/20 blur-[120px]"></div>

        {{-- Content --}}
        <div class="relative px-10 py-20 text-white max-w-5xl">

            {{-- Title --}}
            <h1 class="text-5xl font-extrabold leading-tight drop-shadow-sm">
                Selamat Datang di
                <span
                    class="
                        block
                        bg-gradient-to-r
                        from-blue-300
                        via-green-300
                        to-yellow-300
                        bg-clip-text
                        text-transparent
                        drop-shadow-sm
                    "
                >
                    Media Interaktif Perancangan Busana
                </span>
            </h1>

            {{-- Logos --}}
            <div class="flex items-center gap-6 mt-8">
                <div class="bg-white rounded-full p-3">
                    <img
                        src="{{ asset('storage/logo-ppkd-jakpus.png') }}"
                        alt="PPKD Jakarta Pusat"
                        class="h-24 object-contain"
                    >
                </div>

                <div class="bg-white rounded-full p-3">
                    <img
                        src="{{ asset('storage/logo-ppkd-jaksel.png') }}"
                        alt="PPKD Jakarta Selatan"
                        class="h-24 object-contain"
                    >
                </div>
            </div>

            {{-- Description --}}
            <p class="mt-6 text-xl text-white max-w-2xl leading-relaxed">
                Tingkatkan kemampuan desain dan perancangan busana melalui course dan
                learning path yang dibuat secara profesional dan terstruktur.
            </p>

            {{-- Search --}}
            <div class="relative mt-12 max-w-xl">
                <div class="absolute inset-0 bg-white/60 backdrop-blur-xl rounded-2xl shadow-xl"></div>

                <input
                    type="text"
                    placeholder="Cari course atau learning path..."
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
    </section>

@if($progressItems->where('completed', false)->count())
<section class="mb-8 w-full overflow-visible px-6">
    <h2 class="text-2xl font-bold mb-2">Lanjutkan Progress Anda</h2>

<div class="flex space-x-6 overflow-x-auto p-4 snap-x snap-mandatory px-4">
    @foreach($progressItems->where('completed', false) as $item)
<a href="{{ $item->route }}"
   class="snap-start flex-shrink-0 w-80 group relative flex flex-col p-6 bg-white rounded-3xl border border-gray-100 
          transition hover:-translate-y-1 hover:scale-[1.02] 
          shadow-[0_-2px_8px_rgba(0,0,0,0.1)] mx-2">
            
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->type === 'course' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                {{ ucfirst($item->type) }}
            </span>

            <h3 class="mt-4 text-lg font-bold text-gray-900 group-hover:text-yellow-700 transition">
                {{ $item->title }}
            </h3>

            <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                {{ $item->description }}
            </p>

            <p class="mt-3 flex items-center text-xs text-gray-500">
                <svg class="w-4 h-4 mr-1 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span class="font-medium text-yellow-700">{{ $item->estimated }} menit</span>
            </p>

            <span class="mt-auto ml-auto text-sm font-medium text-yellow-700 group-hover:underline">
                Lanjutkan
            </span>
        </a>
    @endforeach
</div>

</section>
@endif




    {{-- ================= FILTER ================= --}}
    <div class="flex gap-4 mb-8">
        @foreach (['all' => 'Semua', 'course' => 'Course', 'path' => 'Path'] as $key => $label)
            <button
                @click="filter = '{{ $key }}'"
                :class="
                    filter === '{{ $key }}'
                        ? 'bg-yellow-600 text-white shadow-[0_4px_12px_rgba(0,0,0,0.15)]'
                        : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                "
                class="px-7 py-3 rounded-full font-medium transition-all duration-200"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- ================= CARDS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

        @foreach ($items as $item)
            <a
                x-show="match('{{ $item->type }}', '{{ strtolower($item->title) }} {{ strtolower($item->description) }}')"
                href="{{ route('home.detail', ['type' => $item->type, 'id' => $item->id]) }}"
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
                <span
                    class="
                        px-4 py-1.5 rounded-full text-xs font-semibold
                        {{ $item->type === 'course'
                            ? 'bg-yellow-100 text-yellow-700'
                            : 'bg-green-100 text-green-700' }}
                    "
                >
                    {{ ucfirst($item->type) }}
                </span>

                {{-- Title --}}
                <h3 class="mt-4 text-xl font-bold text-gray-900 group-hover:text-yellow-700 transition">
                    {{ $item->title }}
                </h3>

                {{-- Description --}}
                <p class="mt-3 text-sm text-gray-600 line-clamp-4 leading-relaxed">
                    {{ $item->description }}
                </p>

                {{-- Estimated --}}
                <p class="mt-3 flex items-center text-xs text-gray-500">
                    <svg
                        class="w-4 h-4 mr-1 text-gray-700"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>
                    <span class="font-medium text-yellow-700">
                        {{ $item->estimated }} menit
                    </span>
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

</div>

{{-- ================= SCRIPT ================= --}}
<script>
    function searchFilter() {
        return {
            search: '',
            filter: 'all',
            match(type, text) {
                if (this.filter !== 'all' && this.filter !== type) return false
                return text.toLowerCase().includes(this.search.toLowerCase())
            }
        }
    }
</script>

@endsection
