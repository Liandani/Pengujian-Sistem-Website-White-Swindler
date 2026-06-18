@extends('layouts.app')

@section('content')
<div class="py-16 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="max-w-4xl mx-auto text-center mb-20">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-6">Tentang WhiteSwindler</h1>
            <p class="text-xl text-gray-600 leading-relaxed">Misi kami adalah menciptakan ekosistem digital yang aman dan cerdas bagi seluruh masyarakat Indonesia.</p>
        </div>

        <!-- Background Pengmas -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
            <div class="order-2 lg:order-1">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-gray-50">
                    <img src="https://via.placeholder.com/800x600" alt="Kegiatan Pengmas" class="w-full h-auto">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-8">
                        <p class="text-white font-medium">Kegiatan Sosialisasi Literasi Digital</p>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 text-blue-600 text-xs font-bold uppercase tracking-wide mb-6">
                    Background Pengmas
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Latar Belakang Pengabdian Masyarakat</h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    WhiteSwindler lahir dari inisiatif Pengabdian Masyarakat (Pengmas) yang bertujuan untuk menanggulangi maraknya kasus penipuan digital di Indonesia. Kami menyadari bahwa teknologi berkembang pesat, namun literasi keamanan digital masyarakat masih perlu ditingkatkan.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Melalui kolaborasi antara akademisi, mahasiswa, dan praktisi keamanan siber, kami mengembangkan platform ini sebagai sarana edukasi yang berkelanjutan. Kami berkomitmen untuk memberikan pemahaman yang komprehensif mengenai berbagai modus operandi kejahatan siber dan cara pencegahannya.
                </p>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="bg-ws-maroon rounded-[2.5rem] p-12 lg:p-16 text-center text-white mb-24 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-orange-500/20 rounded-full translate-x-1/2 translate-y-1/2 blur-3xl"></div>
            
            <h2 class="text-3xl lg:text-4xl font-bold mb-12 relative z-10">Visi & Misi Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 relative z-10">
                <div class="bg-white/10 rounded-2xl p-8 backdrop-blur-sm border border-white/10 hover:bg-white/20 transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 text-2xl mb-6 mx-auto">
                        👁️
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-orange-200">Visi</h3>
                    <p class="text-lg leading-relaxed">Menjadi platform edukasi keamanan digital terdepan yang memberdayakan masyarakat Indonesia untuk berinternet dengan aman, cerdas, dan percaya diri.</p>
                </div>
                <div class="bg-white/10 rounded-2xl p-8 backdrop-blur-sm border border-white/10 hover:bg-white/20 transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl mb-6 mx-auto">
                        🚀
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-blue-200">Misi</h3>
                    <ul class="text-left space-y-3 text-lg">
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 w-2 h-2 bg-blue-200 rounded-full shrink-0"></span>
                            <span>Menyediakan konten edukasi yang mudah dipahami dan relevan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 w-2 h-2 bg-blue-200 rounded-full shrink-0"></span>
                            <span>Membangun komunitas yang saling mendukung dalam berbagi informasi.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 w-2 h-2 bg-blue-200 rounded-full shrink-0"></span>
                            <span>Berkolaborasi dengan berbagai pihak untuk memperluas jangkauan literasi digital.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Our Team -->
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Tim Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Orang-orang berdedikasi di balik WhiteSwindler yang bekerja keras untuk keamanan digital Anda.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach(range(1, 12) as $i)
            <div class="group">
                <div class="relative overflow-hidden rounded-2xl mb-4 aspect-[3/4]">
                    <img src="https://ui-avatars.com/api/?name=Member+{{ $i }}&background=random&size=400" alt="Team Member {{ $i }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-4">
                        <div class="flex gap-3 justify-center">
                            <a href="#" class="text-white hover:text-orange-400 transition"><span class="sr-only">LinkedIn</span>LI</a>
                            <a href="#" class="text-white hover:text-orange-400 transition"><span class="sr-only">Instagram</span>IG</a>
                        </div>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-900 group-hover:text-ws-maroon transition">Anggota Tim {{ $i }}</h3>
                <p class="text-sm text-gray-500">Posisi / Role {{ $i }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
