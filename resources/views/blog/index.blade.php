@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Blog & Artikel</h1>
            <p class="text-gray-600">Informasi terbaru, tips keamanan, dan berita seputar dunia digital.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition group">
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    @if($post->image)
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="text-xs text-gray-500 mb-2">{{ $post->created_at->format('d M Y') }}</div>
                    <h3 class="font-bold text-xl mb-2 group-hover:text-ws-maroon transition">{{ $post->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-ws-maroon font-medium text-sm hover:underline">Baca Selengkapnya &rarr;</a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Belum ada artikel yang tersedia saat ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
