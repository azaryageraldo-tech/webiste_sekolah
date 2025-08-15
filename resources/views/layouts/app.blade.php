<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Website Sekolah' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    {{-- CSS untuk Animasi Scroll --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100">

    {{-- Elemen Preloader --}}
    <div id="preloader">
        <div class="spinner"></div>
    </div>

    <header class="bg-white shadow-md sticky top-0 z-50">
        <!-- Top Bar -->
        <div class="bg-primary-800 text-white text-xs">
            <div class="container mx-auto px-6 py-1.5 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="mailto:{{ $settings['school_email'] ?? '#' }}" class="flex items-center space-x-1 hover:text-primary-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>{{ $settings['school_email'] ?? 'email@sekolah.sch.id' }}</span>
                    </a>
                    <span class="hidden md:block">|</span>
                    <div class="hidden md:flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>{{ $settings['school_phone'] ?? '(021) 123-456' }}</span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ $settings['social_facebook'] ?? '#' }}" target="_blank" class="hover:text-primary-200">Facebook</a>
                    <a href="{{ $settings['social_instagram'] ?? '#' }}" target="_blank" class="hover:text-primary-200">Instagram</a>
                    <a href="{{ $settings['social_youtube'] ?? '#' }}" target="_blank" class="hover:text-primary-200">YouTube</a>
                </div>
            </div>
        </div>
        
        <!-- Main Navigation -->
        <nav x-data="{ open: false }" class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ isset($settings['school_logo']) ? asset('storage/' . $settings['school_logo']) : asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="h-12 w-auto">
                <div class="flex flex-col">
                    <span class="text-xl font-bold text-gray-800">{{ $settings['school_name'] ?? 'Nama Sekolah' }}</span>
                    <span class="text-xs text-gray-500">Unggul & Berkarakter</span>
                </div>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary-600 font-medium">Beranda</a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @mouseover="open = true" class="flex items-center text-gray-600 hover:text-primary-600 font-medium">
                        <span>Profil</span>
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                    <div x-show="open" @mouseover="open = true" @mouseleave="open = false" x-transition class="absolute mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20">
                        <a href="{{ route('school-profile.vision-mission') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Visi, Misi & Sejarah</a>
                        <a href="{{ route('school-profile.teachers') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Guru & Staf</a>
                        <a href="{{ route('school-profile.facilities') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Fasilitas</a>
                    </div>
                </div>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @mouseover="open = true" class="flex items-center text-gray-600 hover:text-primary-600 font-medium">
                        <span>Kesiswaan</span>
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                    <div x-show="open" @mouseover="open = true" @mouseleave="open = false" x-transition class="absolute mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20">
                        <a href="{{ route('public.extracurriculars.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Ekstrakurikuler</a>
                    </div>
                </div>
                <a href="{{ route('public.posts.index') }}" class="text-gray-600 hover:text-primary-600 font-medium">Berita</a>
                <a href="{{ route('gallery.index') }}" class="text-gray-600 hover:text-primary-600 font-medium">Galeri</a>
                <a href="{{ route('contact.index') }}" class="text-gray-600 hover:text-primary-600 font-medium">Kontak</a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @mouseover="open = true" class="flex items-center text-gray-600 hover:text-primary-600 font-medium">
                        <span>Informasi</span>
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                    <div x-show="open" @mouseover="open = true" @mouseleave="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20">
                        <a href="{{ route('public.testimonials.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Testimoni Alumni</a>
                        <a href="{{ route('public.documents.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">Download Dokumen</a>
                        <a href="{{ route('public.faqs.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600">FAQ</a>
                    </div>
                </div>
            </div>
            <a href="{{ route('registration.create') }}" class="hidden md:block bg-primary-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition duration-300 transform hover:scale-105 whitespace-nowrap">PPDB Online</a>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-gray-600 hover:text-primary-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path><path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </nav>
        
        <!-- Mobile Menu -->
        <div :class="{'block': open, 'hidden': !open}" class="md:hidden bg-white border-t">
            <a href="{{ route('home') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Beranda</a>
            <a href="{{ route('school-profile.vision-mission') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Visi, Misi & Sejarah</a>
            <a href="{{ route('school-profile.teachers') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Guru & Staf</a>
            <a href="{{ route('school-profile.facilities') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Fasilitas</a>
            <a href="{{ route('public.extracurriculars.index') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Ekstrakurikuler</a>
            <a href="{{ route('public.posts.index') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Berita</a>
            <a href="{{ route('gallery.index') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Galeri</a>
            <a href="{{ route('contact.index') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Kontak</a>
            <a href="{{ route('public.testimonials.index') }}" class="block py-2 px-4 text-sm hover:bg-gray-100">Testimoni</a>
            <a href="{{ route('registration.create') }}" class="block py-2 px-4 text-sm bg-primary-50 text-primary-700 font-bold">PPDB Online</a>
        </div>
    </header>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-secondary-900 text-white">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- About School -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ isset($settings['school_logo']) ? asset('storage/' . $settings['school_logo']) : asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="h-12 w-auto">
                        <span class="text-xl font-bold">{{ $settings['school_name'] ?? 'Nama Sekolah' }}</span>
                    </div>
                    <p class="text-sm text-gray-400 pr-8">Menjadi lembaga pendidikan terdepan yang menghasilkan lulusan cerdas, kreatif, berakhlak mulia, dan mampu bersaing di tingkat global.</p>
                </div>
                <!-- Quick Links -->
                <div>
                    <h3 class="font-bold text-lg mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('school-profile.vision-mission') }}" class="text-gray-400 hover:text-primary-300 transition">Profil Sekolah</a></li>
                        <li><a href="{{ route('public.posts.index') }}" class="text-gray-400 hover:text-primary-300 transition">Berita Terbaru</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="text-gray-400 hover:text-primary-300 transition">Galeri Kegiatan</a></li>
                        <li><a href="{{ route('registration.create') }}" class="text-gray-400 hover:text-primary-300 transition">Pendaftaran Siswa</a></li>
                    </ul>
                </div>
                <!-- Contact -->
                <div>
                    <h3 class="font-bold text-lg mb-4">Kontak Kami</h3>
                    <address class="text-sm text-gray-400 not-italic space-y-3">
                        <div class="flex items-start space-x-2">
                            <svg class="w-5 h-5 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $settings['school_address'] ?? 'Alamat sekolah belum diatur.' }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:{{ $settings['school_email'] ?? '#' }}" class="hover:text-primary-300 transition">{{ $settings['school_email'] ?? '-' }}</a>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>{{ $settings['school_phone'] ?? '-' }}</span>
                        </div>
                    </address>
                </div>
            </div>
            <div class="mt-10 border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ $settings['school_name'] ?? 'Website Sekolah' }}. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>
    
    {{-- Script untuk Animasi Scroll --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 800, // Durasi animasi
        once: true, // Animasi hanya berjalan sekali
      });
    </script>
</body>
</html>
