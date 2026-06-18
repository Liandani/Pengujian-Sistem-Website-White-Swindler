@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Webinar Edukasi</h1>
            <p class="text-gray-600">Saksikan rekaman webinar dan diskusi mendalam dengan para ahli keamanan digital.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($webinars as $webinar)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition group">
                <div class="aspect-video bg-gray-200 relative overflow-hidden">
                    @if($webinar->thumbnail)
                        <img src="{{ $webinar->thumbnail }}" alt="{{ $webinar->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-ws-maroon shadow-lg">
                            <svg class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 group-hover:text-ws-maroon transition">{{ $webinar->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $webinar->description }}</p>
                    <a href="{{ route('webinars.show', $webinar->slug) }}" class="text-ws-maroon font-medium text-sm hover:underline">Tonton Sekarang &rarr;</a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Belum ada webinar yang tersedia saat ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
