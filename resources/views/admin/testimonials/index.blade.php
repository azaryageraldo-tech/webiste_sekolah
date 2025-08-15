@extends('layouts.admin')
    @section('content')
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Manajemen Testimoni</h1>
                <p class="text-gray-600 mt-1">Kelola testimoni dari para alumni.</p>
            </div>
            <a href="{{ route('testimonials.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">
                Tambah Testimoni
            </a>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert"><p>{{ session('success') }}</p></div>
        @endif
        <div class="bg-white rounded-2xl shadow-lg overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Foto</th>
                        <th scope="col" class="px-6 py-3">Nama Alumni</th>
                        <th scope="col" class="px-6 py-3">Tahun Lulus</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4"><img src="{{ $testimonial->photo ? asset('storage/' . $testimonial->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->name) }}" class="w-12 h-12 object-cover rounded-full"></td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900">{{ $testimonial->name }}</th>
                        <td class="px-6 py-4">{{ $testimonial->graduation_year }}</td>
                        <td class="px-6 py-4">
                            @if ($testimonial->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-4">
                                <a href="{{ route('testimonials.edit', $testimonial->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center">Belum ada data testimoni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endsection