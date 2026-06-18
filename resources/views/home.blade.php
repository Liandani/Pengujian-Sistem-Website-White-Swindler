@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 flex flex-col-reverse lg:flex-row items-center gap-12">
            <div class="w-full lg:w-1/2">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-50 text-orange-600 text-xs font-bold uppercase tracking-wide mb-6 border border-orange-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Lindungi Diri dari Penipuan Digital
                </div>
                <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                    Waspada Digital: <br>
                    <span class="text-ws-maroon">Cerdas & Aman</span> Online
                </h1>
                <p class="text-gray-600 text-lg mb-8 leading-relaxed max-w-lg">
                    Platform edukasi interaktif untuk melindungi Anda dari berbagai modus penipuan digital. Belajar, berbagi, dan tetap waspada bersama komunitas kami.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#" class="px-8 py-4 bg-ws-maroon text-white font-bold rounded-xl hover:bg-red-900 transition shadow-lg shadow-red-900/20 transform hover:-translate-y-1">
                        Mulai Belajar
                    </a>
                    <a href="#" class="px-8 py-4 bg-white text-gray-700 font-bold rounded-xl border border-gray-200 hover:bg-gray-50 transition transform hover:-translate-y-1">
                        Tentang Kami
                    </a>
                </div>
            </div>
            <div class="w-full lg:w-1/2">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                    <img src="{{ asset('images/hero.png') }}" alt="Waspada Digital Illustration" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </section>


    <!-- Stats Section -->
    <section class="bg-red-50/50 py-16 border-y border-red-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-red-100">
                <div class="p-4">
                    <div class="text-5xl font-extrabold text-ws-maroon mb-2">50k+</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">Pengguna Terlindungi</div>
                </div>
                <div class="p-4">
                    <div class="text-5xl font-extrabold text-ws-maroon mb-2">100k+</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">Konten Edukasi</div>
                </div>
                <div class="p-4">
                    <div class="text-5xl font-extrabold text-ws-maroon mb-2">25k+</div>
                    <div class="text-gray-600 font-medium uppercase tracking-wide text-sm">Webinar Terselenggara</div>
                </div>
            </div>
        </div>
    </section>


    <!-- Features Section -->
    <section class="py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-gray-600 text-lg">Berbagai layanan untuk belajar dan berbagi tentang keamanan digital</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-blue-900/5 transition duration-300 bg-white group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -mr-16 -mt-16 transition group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition relative z-10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 relative z-10">Komik Edukasi</h3>
                    <p class="text-gray-600 mb-6 text-sm leading-relaxed relative z-10">Belajar tentang modus penipuan melalui cerita komik yang menarik dan mudah dipahami.</p>
                    <a href="{{ route('comics.index') }}" class="text-blue-600 font-bold text-sm flex items-center gap-1 hover:gap-2 transition relative z-10">Pelajari Lebih Lanjut <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-orange-900/5 transition duration-300 bg-white group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50 rounded-bl-full -mr-16 -mt-16 transition group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 mb-6 group-hover:scale-110 transition relative z-10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 relative z-10">Bagikan Pengalaman</h3>
                    <p class="text-gray-600 mb-6 text-sm leading-relaxed relative z-10">Ceritakan pengalaman Anda untuk membantu orang lain waspada dan belajar.</p>
                    <a href="{{ route('stories.create') }}" class="text-orange-600 font-bold text-sm flex items-center gap-1 hover:gap-2 transition relative z-10">Pelajari Lebih Lanjut <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 rounded-3xl border border-gray-100 hover:shadow-2xl hover:shadow-purple-900/5 transition duration-300 bg-white group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-purple-50 rounded-bl-full -mr-16 -mt-16 transition group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition relative z-10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 relative z-10">Video Webinar</h3>
                    <p class="text-gray-600 mb-6 text-sm leading-relaxed relative z-10">Saksikan rekaman webinar dan diskusi mendalam dengan para ahli keamanan.</p>
                    <a href="{{ route('webinars.index') }}" class="text-purple-600 font-bold text-sm flex items-center gap-1 hover:gap-2 transition relative z-10">Pelajari Lebih Lanjut <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
                </div>
            </div>
        </div>
    </section>


    <!-- Latest Content Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Latest Comics -->
                <div>
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-bold text-gray-900">Latest Comics</h3>
                        <a href="#" class="text-ws-maroon font-medium text-sm hover:underline">Lihat Semua</a>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="aspect-[4/3] bg-gray-200"></div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg mb-2">Judul Komik Terbaru</h4>
                            <p class="text-gray-600 text-sm mb-4">Deskripsi singkat tentang komik ini...</p>
                            <a href="#" class="inline-block px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Baca Komik</a>
                        </div>
                    </div>
                </div>

                <!-- Latest Webinars -->
                <div>
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-bold text-gray-900">Latest Webinars</h3>
                        <a href="#" class="text-ws-maroon font-medium text-sm hover:underline">Lihat Semua</a>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="aspect-[4/3] bg-gray-200"></div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg mb-2">Judul Webinar Terbaru</h4>
                            <p class="text-gray-600 text-sm mb-4">Deskripsi singkat tentang webinar ini...</p>
                            <a href="#" class="inline-block px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Tonton Webinar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Topics Section -->
    <section class="py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Ancaman yang Kami Bahas</h2>
            <p class="text-gray-600 mb-12">Kenali berbagai modus penipuan digital yang sering terjadi</p>

            <div class="flex flex-wrap justify-center gap-4">
                @foreach(['Phishing & Link Palsu', 'Investasi Bodong', 'Penipuan E-Commerce', 'Pinjaman Online Ilegal', 'Social Engineering', 'Penipuan Undian Berhadiah'] as $topic)
                    <div class="px-6 py-3 rounded-full border border-gray-200 text-gray-600 font-medium hover:border-ws-maroon hover:text-ws-maroon transition cursor-default flex items-center gap-2">
                        <span class="text-orange-500">⚠️</span> {{ $topic }}
                    </div>
                @endforeach
                <div class="px-6 py-3 rounded-full border border-gray-200 text-gray-600 font-medium hover:border-ws-maroon hover:text-ws-maroon transition cursor-pointer">
                    Dan Lain-Lain
                </div>
            </div>
        </div>
    </section>

    <!-- Community CTA -->
    <section class="py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-12 text-center max-w-4xl mx-auto">
                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-ws-maroon mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Bergabunglah dengan Komunitas Kami</h2>
                <p class="text-gray-600 mb-8 max-w-xl mx-auto">Bersama-sama kita bisa menciptakan internet yang lebih aman untuk semua.</p>
                <div class="flex justify-center gap-4">
                    <a href="{{ route('stories.create') }}" class="px-8 py-3 bg-ws-maroon text-white font-semibold rounded-lg hover:bg-red-900 transition">Bagikan Pengalaman</a>
                    <a href="{{ route('contact') }}" class="px-8 py-3 bg-white text-gray-700 font-semibold rounded-lg border border-gray-200 hover:bg-gray-50 transition">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </section>
@endsection
