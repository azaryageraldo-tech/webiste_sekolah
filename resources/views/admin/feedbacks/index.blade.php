@extends('layouts.admin')
    @section('content')
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Kotak Masuk: Saran & Kritik</h1>
            <p class="text-gray-600 mt-1">Lihat semua masukan dari pengunjung website.</p>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert"><p>{{ session('success') }}</p></div>
        @endif
        <div class="bg-white rounded-2xl shadow-lg overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Pengirim</th>
                        <th scope="col" class="px-6 py-3">Subjek</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($feedbacks as $feedback)
                    <tr class="bg-white border-b hover:bg-gray-50 {{ is_null($feedback->read_at) ? 'font-bold' : 'font-normal' }}">
                        <th scope="row" class="px-6 py-4 text-gray-900">
                            {{ $feedback->name }}
                            <span class="block font-normal text-gray-500">{{ $feedback->email }}</span>
                        </th>
                        <td class="px-6 py-4">{{ $feedback->subject }}</td>
                        <td class="px-6 py-4">{{ $feedback->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-4">
                                <a href="{{ route('feedbacks.show', $feedback->id) }}" class="text-blue-600 hover:underline">Baca</a>
                                <form action="{{ route('feedbacks.destroy', $feedback->id) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-4 text-center">Tidak ada pesan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endsection