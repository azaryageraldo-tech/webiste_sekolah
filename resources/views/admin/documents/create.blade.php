@extends('layouts.admin')
@section('content')
    <div class="mb-8"><h1 class="text-3xl font-bold text-gray-800">Upload Dokumen Baru</h1></div>
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                    <input type="text" name="title" id="title" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Opsional)</label>
                    <textarea name="description" id="description" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                </div>
                <div>
                    <label for="document_file" class="block text-sm font-medium text-gray-700 mb-1">Pilih File</label>
                    <input type="file" name="document_file" id="document_file" class="block w-full" required>
                </div>
            </div>
            <div class="mt-8 pt-5 border-t flex justify-end">
                <a href="{{ route('documents.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Simpan</button>
            </div>
        </form>
    </div>
@endsection
