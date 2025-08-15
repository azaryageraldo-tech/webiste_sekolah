@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Galeri Kegiatan</h1>
            <p class="mt-2 opacity-80">Momen dan kegiatan yang terdokumentasi dalam album foto.</p>
        </div>
    </div>

    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse ($albums as $album)
                    <a href="{{ route('gallery.show', $album) }}" class="group block bg-white rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                        <div class="relative h-64 overflow-hidden">
                            @if($album->photos->isNotEmpty())
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" src="{{ asset('storage/' . $album->photos->first()->path) }}" alt="Cover {{ $album->title }}">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 p-4 text-white">
                                <h3 class="font-semibold text-lg">{{ $album->title }}</h3>
                                <p class="text-sm text-gray-300">{{ $album->photos->count() }} Foto</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-gray-500">Belum ada album untuk ditampilkan.</p>
                @endforelse
            </div>
            <div class="mt-12">
                {{ $albums->links() }}
            </div>
        </div>
    </div>
@endsection