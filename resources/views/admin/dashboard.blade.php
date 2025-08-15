@extends('layouts.admin')

@section('content')
    <!-- Page header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Grid untuk Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Kartu Pendaftar Baru -->
        <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-2.305c.395-.429.744-1.135.744-1.135s-1.522.38-3.734-1.132c-2.212-1.513-2.612-4.225-2.612-6.374V4.162c0-2.149.399-4.86.096-4.86H12c-.303 0-1.53.38-1.53 4.86v5.49c0 2.149-.4 4.86-2.612 6.374c-2.212-1.513-3.734 1.132-3.734 1.132s.35.706.744 1.135A9.337 9.337 0 008.375 19.5c.983.336 2.002.372 3.001.372a9.38 9.38 0 00.625-.001z" /></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pendaftar Baru (Pending)</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_registrants'] }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
            <div class="bg-green-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" /></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Artikel Berita</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_posts'] }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
            <div class="bg-purple-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jumlah Guru & Staf</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_teachers'] }}</p>
            </div>
        </div>
    </div>

    <!-- Grid untuk Komponen Baru -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Kolom Pendaftar Terbaru -->
        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Pendaftar Terbaru</h3>
            <div class="space-y-4">
                @forelse ($latestRegistrants as $registrant)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img class="h-10 w-10 rounded-full object-cover" src="{{ $registrant->path_photo ? asset('storage/' . $registrant->path_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($registrant->name) . '&background=random' }}" alt="">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $registrant->name }}</p>
                                <p class="text-xs text-gray-500">{{ $registrant->previous_school }}</p>
                            </div>
                        </div>
                        <a href="{{ route('registrations.show', $registrant->id) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Lihat</a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada pendaftar baru.</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom Agenda Terdekat -->
        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Agenda Terdekat</h3>
            <div class="space-y-4">
                @forelse ($upcomingAgendas as $agenda)
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 bg-blue-100 text-blue-700 font-bold text-center rounded-lg p-2 w-16">
                            <p class="text-2xl">{{ $agenda->start_time->format('d') }}</p>
                            <p class="text-xs uppercase">{{ $agenda->start_time->format('M') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $agenda->title }}</p>
                            <p class="text-sm text-gray-500">{{ $agenda->start_time->format('H:i') }} WIB</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Tidak ada agenda terdekat.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection