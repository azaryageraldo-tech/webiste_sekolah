@extends('layouts.app')

@section('content')
    <section class="relative h-[400px] md:h-[600px] bg-cover bg-center" style="background-image: url('{{ $banners->where('file_type', 'image')->isNotEmpty() ? asset('storage/' . $banners->where('file_type', 'image')->first()->file_path) : asset('images/banner-default.jpg') }}');">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="container mx-auto px-6 h-full flex flex-col justify-center items-start relative z-10 text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight" data-aos="fade-right">
                Pendidikan Berkualitas,<br>Masa Depan Cerah.
            </h1>
            <p class="mt-4 text-lg md:text-xl max-w-xl text-gray-200" data-aos="fade-right" data-aos-delay="200">
                Selamat datang di {{ $settings['school_name'] ?? 'Website Sekolah' }}, tempat kami mencetak generasi penerus yang unggul dan berkarakter.
            </p>
            <div class="mt-8 flex space-x-4" data-aos="fade-right" data-aos-delay="400">
                <a href="{{ route('school-profile.vision-mission') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition duration-300">Tentang Kami</a>
                <a href="{{ route('registration.create') }}" class="bg-white text-gray-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition duration-300">Daftar Sekarang</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Kurikulum Modern</h3>
                    <p class="mt-2 text-gray-600">Kurikulum yang adaptif dan relevan dengan perkembangan zaman untuk masa depan siswa.</p>
                </div>
                <div class="p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Fasilitas Lengkap</h3>
                    <p class="mt-2 text-gray-600">Lingkungan belajar yang didukung oleh fasilitas modern dan memadai.</p>
                </div>
                <div class="p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Tenaga Pendidik Ahli</h3>
                    <p class="mt-2 text-gray-600">Dibimbing oleh guru-guru berpengalaman dan berdedikasi tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1" data-aos="fade-right">
                <h4 class="text-sm font-bold uppercase text-primary-600">Sambutan Hangat</h4>
                <h2 class="text-3xl font-bold text-gray-800 mt-2">Dari Kepala Sekolah</h2>
                <div class="mt-4 text-gray-600 leading-relaxed prose max-w-none text-justify">
                    {!! nl2br(e(Str::limit($settings['headmaster_welcome'] ?? 'Sambutan kepala sekolah belum diatur.', 500))) !!}
                </div>
                <p class="mt-4 font-bold text-gray-800">{{ $settings['headmaster_name'] ?? 'Nama Kepala Sekolah' }}</p>
                <p class="text-sm text-gray-500">Kepala Sekolah</p>
                <a href="{{ route('school-profile.vision-mission') }}" class="mt-6 inline-block text-primary-600 font-semibold hover:underline">Baca Selengkapnya →</a>
            </div>
            <div class="order-1 md:order-2" data-aos="fade-left">
                <img src="{{ isset($settings['headmaster_photo']) ? asset('storage/' . $settings['headmaster_photo']) : asset('images/kepala-sekolah.jpg') }}" alt="Foto Kepala Sekolah" class="rounded-2xl shadow-2xl w-full max-w-md mx-auto">
            </div>
        </div>
    </section>
    
    <section class="py-16">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800">Berita & Pengumuman</h2>
                <p class="text-gray-600 mt-2">Informasi terkini seputar kegiatan dan prestasi sekolah.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($latestPosts as $index => $post)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden group" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <a href="{{ route('public.posts.show', $post->slug) }}" class="block overflow-hidden">
                            <img class="h-56 w-full object-cover group-hover:scale-110 transition-transform duration-300" src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/600x400' }}" alt="Gambar Berita">
                        </a>
                        <div class="p-6">
                            <span class="text-sm text-gray-500">{{ $post->published_at->format('d F Y') }}</span>
                            <h3 class="mt-2 font-bold text-xl text-gray-800 hover:text-primary-600 leading-tight">
                                <a href="{{ route('public.posts.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-2 text-gray-600 text-sm">
                                {{ Str::limit(strip_tags($post->content), 100) }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Belum ada berita untuk ditampilkan.</p>
                @endforelse
            </div>
            <div class="text-center mt-12" data-aos="fade-up">
                <a href="{{ route('public.posts.index') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition duration-300">Lihat Semua Berita</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50" data-aos="fade-up">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Agenda Terdekat</h2>
                <p class="text-gray-600 mt-2">Jangan lewatkan kegiatan-kegiatan penting sekolah.</p>
            </div>
            <div class="max-w-3xl mx-auto space-y-4">
                @forelse ($upcomingAgendas as $agenda)
                    <div class="bg-white p-4 rounded-lg shadow-md flex items-center space-x-4 transition hover:shadow-xl hover:scale-105">
                        <div class="flex-shrink-0 bg-primary-500 text-white font-bold text-center rounded-lg p-3 w-20">
                            <p class="text-3xl">{{ $agenda->start_time->format('d') }}</p>
                            <p class="text-sm uppercase">{{ $agenda->start_time->format('M') }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-lg text-gray-900">{{ $agenda->title }}</p>
                            <p class="text-sm text-gray-500"><span class="font-semibold">Waktu:</span> {{ $agenda->start_time->format('H:i') }} WIB</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 bg-white p-6 rounded-lg shadow-md">Tidak ada agenda terdekat.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection