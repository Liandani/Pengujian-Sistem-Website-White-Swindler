@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2 text-center">Bagikan Pengalaman Anda</h1>
            <p class="text-gray-600 mb-8 text-center">Cerita Anda bisa membantu orang lain terhindar dari penipuan.</p>

            <form action="{{ route('stories.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama (Boleh Samaran)</label>
                    <input type="text" name="name" id="name" required class="w-full rounded-lg border-gray-300 focus:border-ws-maroon focus:ring-ws-maroon shadow-sm" placeholder="Contoh: Budi">
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email (Opsional, tidak akan dipublikasikan)</label>
                    <input type="email" name="email" id="email" class="w-full rounded-lg border-gray-300 focus:border-ws-maroon focus:ring-ws-maroon shadow-sm" placeholder="nama@email.com">
                </div>

                <div class="mb-6">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Cerita Anda</label>
                    <textarea name="content" id="content" rows="6" required class="w-full rounded-lg border-gray-300 focus:border-ws-maroon focus:ring-ws-maroon shadow-sm" placeholder="Ceritakan kronologi kejadian..."></textarea>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-ws-maroon text-white font-bold rounded-lg hover:bg-red-900 transition shadow-lg shadow-red-900/20">
                    Kirim Cerita
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
