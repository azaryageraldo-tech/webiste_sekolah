@extends('layouts.app')

@section('content')
    <article class="py-12 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <header class="mb-8">
                    <a href="{{ route('public.posts.index') }}" class="text-primary-600 hover:underline mb-4 inline-block">&larr; Kembali ke Daftar Berita</a>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
                        {{ $post->title }}
                    </h1>
                    <div class="mt-4 flex items-center space-x-4 text-gray-500 text-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Oleh {{ $post->user->name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Dipublikasikan pada {{ $post->published_at->format('d F Y') }}</span>
                        </div>
                    </div>
                </header>

                @if ($post->image)
                    <figure class="my-8 rounded-lg overflow-hidden shadow-lg">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Utama Berita" class="w-full h-auto">
                    </figure>
                @endif

                <div class="prose lg:prose-lg max-w-none mt-8 text-gray-700 leading-relaxed text-justify">
                    {!! $post->content !!}
                </div>
            </div>
        </div>
    </article>
@endsection