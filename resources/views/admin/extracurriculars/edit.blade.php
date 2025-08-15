@extends('layouts.admin')
@section('content')
    <div class="mb-8"><h1 class="text-3xl font-bold text-gray-800">Edit Ekstrakurikuler</h1></div>
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <form action="{{ route('extracurriculars.update', $extracurricular->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Ekstrakurikuler</label>
                    <input type="text" name="name" id="name" value="{{ $extracurricular->name }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label for="coach_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Pembina</label>
                    <input type="text" name="coach_name" id="coach_name" value="{{ $extracurricular->coach_name }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="md:col-span-2">
                    <label for="schedule" class="block text-sm font-medium text-gray-700 mb-1">Jadwal</label>
                    <input type="text" name="schedule" id="schedule" value="{{ $extracurricular->schedule }}" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="block w-full px-3 py-2 border border-gray-300 rounded-md">{{ $extracurricular->description }}</textarea>
                </div>
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" id="photo" class="block w-full">
                    <img src="{{ asset('storage/' . $extracurricular->photo) }}" class="mt-4 w-48 h-32 object-cover rounded">
                </div>
            </div>
            <div class="mt-8 pt-5 border-t flex justify-end">
                <a href="{{ route('extracurriculars.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Update</button>
            </div>
        </form>
    </div>
@endsection