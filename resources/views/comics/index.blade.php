@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Komik Edukasi</h1>
            <p class="text-xl text-gray-600 mb-8">Belajar mengenali penipuan lewat cerita bergambar yang seru.</p>
            
            <!-- Category Filter -->
            <div class="flex flex-wrap justify-center gap-2">
                <a href="{{ route('comics.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('category') ? 'bg-ws-maroon text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('comics.index', ['category' => $category]) }}" class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('category') == $category ? 'bg-ws-maroon text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($comics as $comic)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition group">
                <div class="aspect-[3/4] bg-gray-200 relative overflow-hidden">
                    @if($comic->cover_image)
                        <img src="{{ $comic->cover_image }}" alt="{{ $comic->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Cover</div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 group-hover:text-ws-maroon transition">{{ $comic->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $comic->description }}</p>
                    <a href="{{ route('comics.show', $comic->slug) }}" class="text-ws-maroon font-medium text-sm hover:underline">Baca Sekarang &rarr;</a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Belum ada komik yang tersedia saat ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
