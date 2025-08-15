@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Data Guru / Staf</h1>

<div class="bg-white p-8 rounded-2xl shadow-lg">
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('name', $teacher->name) }}">
            </div>
            <div>
                <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Jabatan / Mata Pelajaran</label>
                <input type="text" name="position" id="position" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('position', $teacher->position) }}">
            </div>
            <div>
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Biografi Singkat (Opsional)</label>
                <textarea name="bio" id="bio" rows="4" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm">{{ old('bio', $teacher->bio) }}</textarea>
            </div>
            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Foto (Kosongkan jika tidak ingin ganti)</label>
                @if ($teacher->photo)
                    <div class="my-2">
                        <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Foto saat ini" class="w-24 h-24 object-cover rounded-full">
                    </div>
                @endif
                <input type="file" name="photo" id="photo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('teachers.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">Batal</a>
            <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection