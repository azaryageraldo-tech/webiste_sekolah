@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Pengaturan Profil Sekolah</h1>
        <p class="text-gray-600 mt-1">Kelola informasi dasar mengenai Visi, Misi, dan Sejarah sekolah.</p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-lg">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="visi" class="block text-sm font-medium text-gray-700 mb-1">Visi</label>
                    <textarea name="visi" id="visi" rows="5" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ $settings['visi'] ?? '' }}</textarea>
                </div>
                <div>
                    <label for="misi" class="block text-sm font-medium text-gray-700 mb-1">Misi</label>
                    <textarea name="misi" id="misi" rows="8" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ $settings['misi'] ?? '' }}</textarea>
                </div>
                <div>
                    <label for="sejarah" class="block text-sm font-medium text-gray-700 mb-1">Sejarah Singkat</label>
                    <textarea name="sejarah" id="sejarah" rows="10" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ $settings['sejarah'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection