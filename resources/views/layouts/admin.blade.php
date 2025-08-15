<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Website Sekolah</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="amvrjzu56b44ojg8qz3ss2ro2gta5dizr7l5gvdlhnoo4d9b" referrerpolicy="origin"></script>
</head>
<body class="font-sans antialiased bg-slate-100">
    <div x-data="{ sidebarOpen: true }" class="flex min-h-screen">
        <aside 
            class="bg-gray-900 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform md:relative md:translate-x-0 transition duration-200 ease-in-out"
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
        >
            <a href="{{ route('admin.dashboard') }}" class="text-white flex flex-col items-center space-y-3 px-4">
                <img src="{{ asset('logo-sekolah.png') }}" alt="Logo Sekolah" class="h-16 w-auto">
                <span class="text-lg font-bold">Website Sekolah</span>
            </a>
            
            <nav class="mt-10 px-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                    <span>Dashboard</span>
                </a>

                {{-- Grup Manajemen Akademik --}}
                <div class="mt-4">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Akademik</p>
                    <a href="{{ route('registrations.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('registrations.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-2.305c.395-.429.744-1.135.744-1.135s-1.522.38-3.734-1.132c-2.212-1.513-2.612-4.225-2.612-6.374V4.162c0-2.149.399-4.86.096-4.86H12c-.303 0-1.53.38-1.53 4.86v5.49c0 2.149-.4 4.86-2.612 6.374c-2.212-1.513-3.734 1.132-3.734 1.132s.35.706.744 1.135A9.337 9.337 0 008.375 19.5c.983.336 2.002.372 3.001.372a9.38 9.38 0 00.625-.001z" /></svg>
                        <span>Pendaftaran (PPDB)</span>
                    </a>
                    <a href="{{ route('teachers.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('teachers.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        <span>Guru & Staf</span>
                    </a>
                    <a href="{{ route('extracurriculars.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('extracurriculars.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                        <span>Ekstrakurikuler</span>
                    </a>
                </div>

                {{-- Grup Manajemen Konten --}}
                <div class="mt-4">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Konten Website</p>
                    <a href="{{ route('feedbacks.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('feedbacks.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span>Kotak Masuk</span>
                    </a>
                    <a href="{{ route('pages.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('pages.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                        <span>Halaman Statis</span>
                    </a>
                    <a href="{{ route('facilities.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('facilities.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        <span>Manajemen Fasilitas</span>
                    </a>
                    <a href="{{ route('posts.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('posts.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" /></svg>
                        <span>Berita & Pengumuman</span>
                    </a>
                    <a href="{{ route('agendas.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('agendas.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18M12 12.75h.008v.008H12v-.008z" /></svg>
                        <span>Agenda Kegiatan</span>
                    </a>
                    <a href="{{ route('albums.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('albums.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        <span>Galeri</span>
                    </a>
                    <a href="{{ route('banners.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('banners.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 3.75l-4.125 4.125m0 0l-4.125 4.125M11.625 7.875l4.125 4.125m-8.25-4.125l4.125 4.125m6.375-10.125a2.25 2.25 0 012.25 2.25v10.125a2.25 2.25 0 01-2.25 2.25H5.25a2.25 2.25 0 01-2.25-2.25V6a2.25 2.25 0 012.25-2.25h13.5z" /></svg>
                        <span>Manajemen Banner</span>
                    </a>
                    <a href="{{ route('testimonials.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('testimonials.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>Testimoni Alumni</span>
                    </a>
                    <a href="{{ route('documents.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('documents.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 12.75a3.375 3.375 0 117.5 0m-7.5 0a3.375 3.375 0 10-7.5 0m7.5 0h7.5m-7.5 0h-7.5" /></svg>
                        <span>Manajemen Dokumen</span>
                    </a>
                    <a href="{{ route('faqs.index') }}" class="flex items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('faqs.*') ? 'bg-gray-700' : '' }}">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                        <span>Manajemen FAQ</span>
                    </a>
                </div>
                
                {{-- Grup Pengaturan --}}
                <div class="mt-4">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengaturan</p>
                    <div x-data="{ open: {{ request()->routeIs(['settings.*', 'website-settings.*']) ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="w-full flex justify-between items-center space-x-2 py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">
                            <div class="flex items-center space-x-2">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-1.007 1.11-1.007h1.093c.55 0 1.02.465 1.11 1.007l.073.438c.11.66.057 1.291-.172 1.86l-.06.117c-.22.42-.159.925.156 1.296l.115.132c.373.436.93.707 1.523.707h.211c.635 0 1.18-.493 1.243-1.117l.068-.676c.06-.59.435-1.083.986-1.284l.147-.056c.52-.198 1.09-.333 1.69-.333h1.2c.618 0 1.12.502 1.12 1.12v1.2c0 .6-.135 1.17-.333 1.69l-.056.147c-.2.55-.694.926-1.284.986l-.676.068c-.624.063-1.117.608-1.117 1.243v.211c0 .593-.271 1.149-.707 1.523l-.132.115c-.32.215-.72.277-1.14.156l-.117-.06c-.57-.23-1.2-.282-1.86-.172l-.438.073c-.542.09-1.007.56-1.007 1.11v1.093c0 .55-.465 1.02-1.007 1.11l-.438.073c-.66.11-1.291.057-1.86-.172l-.117-.06c-.42-.22-.925-.159-1.296.156l-.132.115c-.436.373-.707.93-.707 1.523v.211c0 .635-.493 1.18-1.117 1.243l-.676.068c-.59.06-1.083.435-1.284.986l-.056.147c-.198.52-.333 1.09-.333 1.69v1.2c0 .618-.502 1.12-1.12 1.12h-1.2c-.6 0-1.17-.135-1.69-.333l-.147-.056c-.55-.2-.926-.694-.986-1.284l-.068-.676c-.063-.624-.608-1.117-1.243-1.117h-.211c-.593 0-1.149-.271-1.523-.707l-.115-.132c-.215-.32-.277-.72-.156-1.14l.06-.117c.23-.57.282-1.2.172-1.86l-.073-.438c-.09-.542-.56-1.007-1.11-1.007h-1.093c-.55 0-1.02-.465-1.11-1.007l-.073-.438c-.11-.66-.057-1.291.172-1.86l.06-.117c.22-.42.159-.925-.156-1.296l-.115-.132c-.373-.436-.93-.707-1.523-.707h-.211c-.635 0-1.18-.493-1.243-1.117l-.068-.676c-.06-.59-.435-1.083-.986-1.284l-.147-.056c-.52-.198-1.09-.333-1.69-.333h-1.2c-.618 0-1.12-.502-1.12-1.12v-1.2c0-.6.135-1.17.333-1.69l.056-.147c.2-.55.694-.926 1.284-.986l.676-.068c.624-.063 1.117-.608 1.117-1.243v-.211c0-.593.271-1.149.707-1.523l.132-.115c.32-.215.72-.277 1.14-.156l.117.06c.57.23 1.2.282 1.86.172l.438-.073c.542-.09 1.007-.56 1.007-1.11v-1.093c0-.55.465-1.02 1.007-1.11l.438-.073zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" /></svg>
                                <span>Pengaturan</span>
                            </div>
                            <svg class="w-4 h-4" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                        <div x-show="open" class="pl-8 mt-2 space-y-2">
                            <a href="{{ route('settings.index') }}" class="block text-sm py-1 rounded hover:text-white {{ request()->routeIs('settings.*') ? 'text-white font-semibold' : 'text-gray-400' }}">Visi, Misi & Sejarah</a>
                            <a href="{{ route('website-settings.index') }}" class="block text-sm py-1 rounded hover:text-white {{ request()->routeIs('website-settings.*') ? 'text-white font-semibold' : 'text-gray-400' }}">Pengaturan Website</a>
                        </div>
                    </div>
                </div>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="flex justify-between items-center p-4 bg-white border-b-2 border-slate-200">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none focus:text-gray-700 md:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h1 class="text-xl font-semibold invisible">Header</h1>
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" class="relative z-10 block h-8 w-8 rounded-full overflow-hidden border-2 border-gray-600 focus:outline-none focus:border-white">
                        <img class="h-full w-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="Your avatar">
                    </button>
                    <div x-show="dropdownOpen" @click="dropdownOpen = false" class="fixed inset-0 h-full w-full z-10"></div>
                    <div x-show="dropdownOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-md overflow-hidden shadow-xl z-20">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white">{{ __('Log Out') }}</a>
                        </form>
                    </div>
                </div>
            </header>
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
