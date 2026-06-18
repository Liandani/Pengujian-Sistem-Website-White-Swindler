@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('webinars.index') }}" class="text-gray-500 hover:text-ws-maroon text-sm flex items-center gap-1">
                    &larr; Kembali ke Daftar Webinar
                </a>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">{{ $webinar->title }}</h1>
            
            <div class="bg-black rounded-2xl shadow-lg overflow-hidden mb-8 aspect-video relative">
                <!-- Video Player Placeholder -->
                <div class="absolute inset-0 flex items-center justify-center text-white">
                    <div class="text-center">
                        <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p>Video Player Placeholder</p>
                        <p class="text-sm text-gray-400 mt-2">{{ $webinar->video_url }}</p>
                    </div>
                </div>
            </div>

            <div class="prose max-w-none text-gray-600">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Deskripsi Webinar</h3>
                <p>{{ $webinar->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
