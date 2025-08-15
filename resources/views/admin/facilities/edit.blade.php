@extends('layouts.admin')
@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Fasilitas</h1>
    </div>
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <form action="{{ route('facilities.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" id="name" value="{{ $facility->name }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="block w-full px-3 py-2 border border-gray-300 rounded-md">{{ $facility->description }}</textarea>
                </div>
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Fasilitas (Opsional)</label>
                    <input type="file" name="photo" id="photo" class="block w-full">
                    <img src="{{ asset('storage/' . $facility->photo) }}" class="mt-4 w-48 h-32 object-cover rounded">
                </div>
            </div>
            <div class="mt-8 pt-5 border-t">
                <div class="flex justify-end">
                    <a href="{{ route('facilities.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Update</button>
                </div>
            </div>
        </form>
    </div>
@endsection