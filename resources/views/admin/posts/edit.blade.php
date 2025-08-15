@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4">
    <h2 class="text-2xl font-semibold leading-tight mb-4">Edit Berita</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Judul:</label>
            <input type="text" name="title" id="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('title', $post->title) }}">
        </div>
        <div class="mb-4">
            <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Konten:</label>
            <textarea name="content" id="content" rows="10" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">{{ old('content', $post->content) }}</textarea>
        </div>
        <div class="mb-4">
            <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Gambar Unggulan (Kosongkan jika tidak ingin ganti):</label>
            @if ($post->image)
                <div class="my-2"><img src="{{ asset('storage/' . $post->image) }}" alt="Gambar saat ini" class="w-48 h-auto"></div>
            @endif
            <input type="file" name="image" id="image" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>
        <div class="mb-4">
            <label for="published_at" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Publikasi:</label>
            <input type="datetime-local" name="published_at" id="published_at" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('published_at', $post->published_at) }}">
        </div>
        {{-- Tambahkan Checkbox Publikasi --}}
        <div class="mb-6">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" @checked(old('is_published', $post->is_published))>
                <span class="ml-2 text-sm text-gray-600">Publikasikan Berita</span>
            </label>
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Berita</button>
            <a href="{{ route('posts.index') }}" class="inline-block font-bold text-sm text-blue-600 hover:text-blue-800">Batal</a>
        </div>
    </form>
</div>
@endsection