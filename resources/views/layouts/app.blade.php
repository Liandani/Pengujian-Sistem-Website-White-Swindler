<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WhiteSwindler - Waspada Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased text-gray-800 bg-white">
    <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <span class="text-2xl font-extrabold text-ws-maroon tracking-tight group-hover:opacity-90 transition">WhiteSwindler</span>
            </a>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Home
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('comics.index') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Comics
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('webinars.index') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Webinars
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Blog
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('stories.create') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Share Story
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('about') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    About Us
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
                <a href="{{ route('contact') }}" class="text-sm font-semibold text-gray-600 hover:text-ws-maroon transition relative group">
                    Contact
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-ws-maroon transform scale-x-0 group-hover:scale-x-100 transition origin-left"></span>
                </a>
            </nav>

            <!-- Search -->
            <button class="p-2 text-gray-400 hover:text-ws-maroon transition hover:bg-red-50 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </button>
        </div>
    </header>


    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-100 py-12 mt-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-xl font-bold text-ws-maroon">WhiteSwindler</span>
                    </div>
                    <div class="flex gap-4 mt-6">
                        <!-- Social Icons -->
                        <a href="#" class="text-gray-400 hover:text-ws-maroon transition" title="Instagram">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-ws-maroon transition" title="YouTube">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-ws-maroon transition" title="WhatsApp">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-ws-maroon transition" title="TikTok">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v6.16c0 2.52-1.12 4.84-2.92 6.48-1.4 1.28-3.26 2.06-5.27 2.1-2.61.05-5.14-1.06-6.79-3.01-1.65-1.95-2.35-4.58-1.9-7.1.44-2.53 1.86-4.85 3.94-6.35 2.08-1.5 4.68-2.07 7.24-1.57.43.09.85.22 1.26.39v4.5c-.21-.13-.43-.24-.66-.34-.63-.26-1.33-.37-2.01-.29-1.26.15-2.38.85-3.03 1.89-.65 1.04-.76 2.35-.31 3.49.46 1.16 1.45 2.02 2.66 2.32 1.21.3 2.51-.04 3.47-.91.96-.87 1.52-2.12 1.52-3.41v-12.42z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Menu -->
                <div>
                    <h3 class="font-bold mb-4">Menu</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="{{ route('home') }}" class="hover:text-ws-maroon transition">Home</a></li>
                        <li><a href="{{ route('comics.index') }}" class="hover:text-ws-maroon transition">Comics</a></li>
                        <li><a href="{{ route('webinars.index') }}" class="hover:text-ws-maroon transition">Webinars</a></li>
                        <li><a href="{{ route('stories.create') }}" class="hover:text-ws-maroon transition">Share Story</a></li>
                    </ul>
                </div>

                <!-- Resources -->
                <div>
                    <h3 class="font-bold mb-4">Sumber Daya</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="{{ route('contact') }}" class="hover:text-ws-maroon transition">Contact</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-ws-maroon transition">About Us</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-ws-maroon transition">Blog</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="font-bold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li>info@whiteswindler.com</li>
                        <li>+62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-100 mt-12 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} WhiteSwindler. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
