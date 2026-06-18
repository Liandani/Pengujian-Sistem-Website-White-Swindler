@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('blog.index') }}" class="text-gray-500 hover:text-ws-maroon text-sm flex items-center gap-1">
                    &larr; Kembali ke Blog
                </a>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
            <div class="text-gray-500 text-sm mb-8">Diposting pada {{ $post->created_at->format('d F Y') }}</div>

            @if($post->image)
            <div class="rounded-2xl overflow-hidden mb-8 shadow-sm">
                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-auto">
            </div>
            @endif

            <div class="prose max-w-none text-gray-800">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>
    </div>
</div>
@endsection
