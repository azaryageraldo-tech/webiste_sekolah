@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Berita & Pengumuman</h1>
            <p class="mt-2 opacity-80">Ikuti informasi dan kegiatan terbaru dari sekolah kami.</p>
        </div>
    </div>

    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($posts as $post)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden group flex flex-col">
                        <a href="{{ route('public.posts.show', $post->slug) }}" class="block overflow-hidden">
                            <img class="h-56 w-full object-cover group-hover:scale-110 transition-transform duration-300" src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/600x400' }}" alt="Gambar Berita">
                        </a>
                        <div class="p-6 flex flex-col flex-grow">
                            <span class="text-sm text-gray-500">{{ $post->published_at->format('d F Y') }}</span>
                            <h3 class="mt-2 font-bold text-xl text-gray-800 leading-tight flex-grow">
                                <a href="{{ route('public.posts.show', $post->slug) }}" class="hover:text-primary-600">{{ $post->title }}</a>
                            </h3>
                            <div class="mt-4">
                                <a href="{{ route('public.posts.show', $post->slug) }}" class="font-semibold text-primary-600 hover:underline">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Belum ada berita untuk ditampilkan.</p>
                @endforelse
            </div>
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection