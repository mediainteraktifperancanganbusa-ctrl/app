@extends('layouts.admin')

@section('title','YouTube Studio')

@section('content')
<div class="max-w-7xl mx-auto mt-10 space-y-8">

    {{-- Tombol Aksi --}}
    <div class="flex flex-wrap justify-center gap-4 mt-4">

        <a href="https://studio.youtube.com/channel/UC5sXV9J66kJsVz04Ftx03rQ/videos" target="_blank">
            <x-primary-button class="bg-red-600 hover:bg-red-700 text-white flex items-center gap-2">
                <i class="uil uil-upload"></i> Open YouTube Studio
            </x-primary-button>
        </a>

        @if(!$authorized)
            <a href="{{ route('admin.youtube.oauth') }}"
               class="px-6 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition flex items-center gap-2">
                <i class="uil uil-google"></i> Authorize Google
            </a>
        @else
            <form action="{{ route('admin.youtube.fetchMetadata') }}" method="POST">
                @csrf
                <x-primary-button class="bg-green-600 hover:bg-green-700 flex items-center gap-2">
                    <i class="uil uil-sync"></i> Fetch Metadata
                </x-primary-button>
            </form>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-xl shadow">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Video --}}
    <div class="bg-white rounded-2xl shadow-lg border border-yellow-200 overflow-hidden mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-gray-700">
                <thead class="bg-yellow-100 text-yellow-800 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-3 border-b">#</th>
                        <th class="px-4 py-3 border-b">Thumbnail</th>
                        <th class="px-4 py-3 border-b">Title</th>
                        <th class="px-4 py-3 border-b">Description</th>
                        <th class="px-4 py-3 border-b">Duration</th>
                        <th class="px-4 py-3 border-b">Channel</th>
                        <th class="px-4 py-3 border-b">Views</th>
                        <th class="px-4 py-3 border-b">Likes</th>
                        <th class="px-4 py-3 border-b">Comments</th>
                        <th class="px-4 py-3 border-b">Published</th>
                        <th class="px-4 py-3 border-b">Tags</th>
                        <th class="px-4 py-3 border-b">URL</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($videos as $video)
                        <tr class="hover:bg-yellow-50 transition">
                            <td class="px-4 py-3">
                                {{ $loop->iteration + ($videos->currentPage() - 1) * $videos->perPage() }}
                            </td>

                            <td class="px-4 py-3">
                                <img src="{{ $video->thumbnail }}" width="120"
                                     class="rounded-lg shadow border border-gray-200">
                            </td>

                            <td class="px-4 py-3 font-semibold text-gray-800">
                                {{ $video->title }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ Str::limit($video->description, 100) }}
                            </td>

                            <td class="px-4 py-3">
                                @php
                                    $iso = $video->duration; // PT1H2M30S
                                    preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $iso, $m);
                                    $h = isset($m[1]) ? str_pad($m[1],2,'0',STR_PAD_LEFT) : '00';
                                    $mn = isset($m[2]) ? str_pad($m[2],2,'0',STR_PAD_LEFT) : '00';
                                    $s = isset($m[3]) ? str_pad($m[3],2,'0',STR_PAD_LEFT) : '00';
                                @endphp
                                {{ "$h:$mn:$s" }}
                            </td>

                            <td class="px-4 py-3">{{ $video->channel_title }}</td>

                            <td class="px-4 py-3">{{ number_format($video->view_count) }}</td>

                            <td class="px-4 py-3">{{ number_format($video->like_count) }}</td>

                            <td class="px-4 py-3">{{ number_format($video->comment_count) }}</td>

                            <td class="px-4 py-3">
                                {{ $video->published_at ? \Carbon\Carbon::parse($video->published_at)->format('d M Y H:i') : '-' }}
                            </td>

<td class="px-4 py-3">
    @if($video->tags)
        @foreach(explode(',', $video->tags) as $tag)
            <span class="inline-block bg-blue-100 text-blue-700 text-xs font-medium px-2 py-1 rounded-full mr-2 mb-1">
                {{ trim($tag) }}
            </span>
        @endforeach
    @endif
</td>


                            <td class="px-4 py-3">
                                <a href="https://www.youtube.com/watch?v={{ $video->youtube_id }}"
                                   target="_blank"
                                   class="text-blue-600 hover:underline">
                                    Watch
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-6 text-gray-500">
                                Belum ada video yang diambil metadata-nya.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4 bg-yellow-50 border-t border-yellow-200">
            {{ $videos->links('pagination::tailwind') }}
        </div>
    </div>

</div>
@endsection
