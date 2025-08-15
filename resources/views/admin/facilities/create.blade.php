@extends('layouts.admin')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Tambah Fasilitas Baru</h1>
    </div>
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <form action="{{ route('facilities.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" id="name" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                </div>
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Foto Fasilitas</label>
                    <input type="file" name="photo" id="photo" class="block w-full" required>
                </div>
            </div>
            <div class="mt-8 pt-5 border-t">
                <div class="flex justify-end">
                    <a href="{{ route('facilities.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Simpan</button>
                </div>
            </div>
        </form>
    </div>
@endsection