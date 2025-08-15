@extends('layouts.admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Album Galeri</h1>
            <p class="text-gray-600 mt-1">Kelola album untuk mengkategorikan foto dan video.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('albums.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Buat Album Baru
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($albums as $album)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col">
                <a href="{{ route('albums.show', $album->id) }}" class="block h-40">
                    {{-- PERUBAHAN DI SINI --}}
                    @if($album->photos->isNotEmpty())
                        {{-- Jika ada foto, tampilkan foto pertama sebagai sampul --}}
                        <img src="{{ asset('storage/' . $album->photos->first()->path) }}" alt="Cover {{ $album->title }}" class="w-full h-full object-cover">
                    @else
                        {{-- Jika tidak ada foto, tampilkan placeholder --}}
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        </div>
                    @endif
                </a>
                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="font-bold text-lg text-gray-800">{{ $album->title }}</h3>
                    <p class="text-sm text-gray-600 mt-1 flex-grow">{{ Str::limit($album->description, 50) }}</p>
                    
                    <div class="mt-4 flex justify-end items-center space-x-2">
                        <a href="{{ route('albums.edit', $album->id) }}" class="flex items-center space-x-1 px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold hover:bg-yellow-200 transition-colors">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('albums.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Menghapus album akan menghapus semua foto di dalamnya. Anda yakin?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center space-x-1 px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold hover:bg-red-200 transition-colors">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada album yang dibuat. Silakan buat album pertama Anda.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">
        {{ $albums->links() }}
    </div>
@endsection