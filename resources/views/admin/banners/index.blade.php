@extends('layouts.admin')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Banner</h1>
        <p class="text-gray-600 mt-1">Kelola gambar dan video untuk slider di halaman utama.</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-lg mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Banner Baru</h2>
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="banner_file" class="block text-sm font-medium text-gray-700 mb-1">Pilih File (JPG, PNG, MP4)</label>
                <input type="file" name="banner_file" id="banner_file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div class="text-right">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Upload</button>
            </div>
        </form>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse ($banners as $banner)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                @if ($banner->file_type === 'video')
                    <video muted loop class="w-full h-48 object-cover"><source src="{{ asset('storage/' . $banner->file_path) }}" type="video/mp4"></video>
                @else
                    <img src="{{ asset('storage/' . $banner->file_path) }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-4 flex justify-end">
                    <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus banner ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">Belum ada banner yang diupload.</p>
        @endforelse
    </div>
@endsection