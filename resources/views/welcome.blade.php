{{--
File ini diringkas agar tidak merusak tampilan.
Di project WhiteSwindler, halaman yang digunakan adalah resources/views/home.blade.php dan layout layouts.app.
Konten welcome.blade.php default Laravel sengaja diganti agar tidak tampil “berantakan”.
--}}

@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">WhiteSwindler</h1>
                <p class="text-gray-600">Halaman <code>welcome</code> tidak digunakan sebagai homepage. Silakan kembali ke homepage.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block px-6 py-3 bg-ws-maroon text-white font-semibold rounded-lg hover:bg-red-900 transition">
                    Ke Homepage
                </a>
            </div>
        </div>
    </div>
@endsection

