@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('comics.index') }}" class="text-gray-500 hover:text-ws-maroon text-sm flex items-center gap-1">
                    &larr; Kembali ke Daftar Komik
                </a>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">{{ $comic->title }}</h1>
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <!-- Comic Reader Placeholder -->
                <!-- In a real app, this might be a slider or a vertical list of images -->
                <div class="aspect-[3/4] bg-gray-100 flex items-center justify-center">
                    <p class="text-gray-500">Area Baca Komik (Image/PDF Viewer)</p>
                    <!-- If file_path exists, we would display it here -->
                </div>
            </div>

            <div class="prose max-w-none text-gray-600">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Tentang Cerita Ini</h3>
                <p>{{ $comic->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
