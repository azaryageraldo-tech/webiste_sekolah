@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <a href="{{ route('gallery.index') }}" class="text-sm opacity-80 hover:underline mb-2 inline-block">&larr; Kembali ke Semua Album</a>
            <h1 class="text-4xl font-bold">{{ $album->title }}</h1>
            <p class="mt-2 opacity-80 max-w-2xl mx-auto">{{ $album->description }}</p>
        </div>
    </div>

    <div class="py-20" x-data="{
        photos: {{ json_encode($album->photos->map(fn($p) => ['path' => asset('storage/' . $p->path), 'caption' => $p->caption])) }},
        selectedPhoto: null,
        open(index) { this.selectedPhoto = this.photos[index] },
        close() { this.selectedPhoto = null },
        next() {
            let currentIndex = this.photos.findIndex(p => p.path === this.selectedPhoto.path);
            let nextIndex = (currentIndex + 1) % this.photos.length;
            this.selectedPhoto = this.photos[nextIndex];
        },
        prev() {
            let currentIndex = this.photos.findIndex(p => p.path === this.selectedPhoto.path);
            let prevIndex = (currentIndex - 1 + this.photos.length) % this.photos.length;
            this.selectedPhoto = this.photos[prevIndex];
        }
    }">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @forelse ($album->photos as $index => $photo)
                    <div @click="open({{ $index }})" class="cursor-pointer overflow-hidden rounded-lg shadow-md aspect-square">
                        <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->caption ?? 'Foto Galeri' }}" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-300">
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Album ini belum memiliki foto.</p>
                @endforelse
            </div>
        </div>

        <div x-show="selectedPhoto" @keydown.escape.window="close()" @keydown.arrow-right.window="next()" @keydown.arrow-left.window="prev()" x-transition class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 p-4" style="display: none;">
            <button @click="close()" class="absolute top-4 right-4 text-white text-3xl">&times;</button>
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl p-2 bg-white/10 rounded-full">&larr;</button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl p-2 bg-white/10 rounded-full">&rarr;</button>
            <div class="text-center">
                <img :src="selectedPhoto?.path" class="max-w-[90vw] max-h-[85vh] rounded-lg shadow-xl">
                <p x-text="selectedPhoto?.caption" class="text-white mt-4 text-sm" x-show="selectedPhoto?.caption"></p>
            </div>
        </div>
    </div>
@endsection