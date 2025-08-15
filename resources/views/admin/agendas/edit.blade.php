@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Agenda</h1>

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

    <form action="{{ route('agendas.update', $agenda->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Nama Kegiatan</label>
                <input type="text" name="title" id="title" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('title', $agenda->title) }}">
            </div>
            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                <input type="datetime-local" name="start_time" id="start_time" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('start_time', $agenda->start_time) }}">
            </div>
            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai (Opsional)</label>
                <input type="datetime-local" name="end_time" id="end_time" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ old('end_time', $agenda->end_time) }}">
            </div>
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="4" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm">{{ old('description', $agenda->description) }}</textarea>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('agendas.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">Batal</a>
            <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Update Agenda</button>
        </div>
    </form>
</div>
@endsection