@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Cerita Komunitas</h1>
            <p class="text-gray-600 mb-8">Pengalaman nyata dari mereka yang pernah menghadapi upaya penipuan.</p>
            <a href="{{ route('stories.create') }}" class="inline-block px-6 py-3 bg-ws-maroon text-white font-medium rounded-lg hover:bg-red-900 transition">
                Bagikan Cerita Anda
            </a>
        </div>

        @if(session('success'))
            <div class="max-w-2xl mx-auto mb-8 p-4 bg-green-50 text-green-700 rounded-lg border border-green-200 text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            @forelse($stories as $story)
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 font-bold">
                        {{ substr($story->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $story->name }}</h3>
                        <div class="text-xs text-gray-500">{{ $story->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div class="prose prose-sm text-gray-600">
                    <p>{{ Str::limit($story->content, 200) }}</p>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-50">
                    <button class="text-ws-maroon text-sm font-medium hover:underline">Baca Selengkapnya</button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Belum ada cerita yang dibagikan. Jadilah yang pertama!
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
