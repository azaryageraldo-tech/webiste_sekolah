@extends('layouts.admin')
    @section('content')
        <div class="mb-8"><h1 class="text-3xl font-bold text-gray-800">Edit Testimoni</h1></div>
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Alumni</label>
                        <input type="text" name="name" id="name" value="{{ $testimonial->name }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    </div>
                    <div>
                        <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus</label>
                        <input type="text" name="graduation_year" id="graduation_year" value="{{ $testimonial->graduation_year }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Testimoni</label>
                        <textarea name="content" id="content" rows="5" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>{{ $testimonial->content }}</textarea>
                    </div>
                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="photo" id="photo" class="block w-full">
                        <img src="{{ asset('storage/' . $testimonial->photo) }}" class="mt-4 w-24 h-24 object-cover rounded-full">
                    </div>
                    <div class="md:col-span-2 flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" class="h-4 w-4 text-indigo-600 border-gray-300 rounded" @checked($testimonial->is_active)>
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">Aktifkan dan tampilkan di halaman publik</label>
                    </div>
                </div>
                <div class="mt-8 pt-5 border-t flex justify-end">
                    <a href="{{ route('testimonials.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Update</button>
                </div>
            </form>
        </div>
    @endsection