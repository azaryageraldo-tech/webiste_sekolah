@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Halaman: {{ $page->title }}</h1>

<form action="{{ route('pages.update', $page->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-lg">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Halaman</label>
                <input type="text" name="title" id="title" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('title', $page->title) }}">
            </div>
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten Halaman</label>
                <textarea name="content" id="content-editor" class="content-editor">{{ old('content', $page->content) }}</textarea>
            </div>
        </div>
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Publikasi</h3>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="is_published" name="is_published" type="checkbox" value="1" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" @checked(old('is_published', $page->is_published))>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_published" class="font-medium text-gray-700">Publikasikan Halaman</label>
                        <p class="text-gray-500">Jika dicentang, halaman akan bisa diakses oleh pengunjung.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('pages.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">Batal</a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Update</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        tinymce.init({
            selector: 'textarea.content-editor',
            plugins: 'code table lists image link',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table | link image',
            height: 500
        });
    });
</script>
@endsection