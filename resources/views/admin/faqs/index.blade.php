@extends('layouts.admin')
    @section('content')
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Manajemen FAQ</h1>
                <p class="text-gray-600 mt-1">Kelola daftar pertanyaan yang sering diajukan.</p>
            </div>
            <a href="{{ route('faqs.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">
                Tambah FAQ
            </a>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert"><p>{{ session('success') }}</p></div>
        @endif
        <div class="bg-white rounded-2xl shadow-lg overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Pertanyaan</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900">{{ Str::limit($faq->question, 80) }}</th>
                        <td class="px-6 py-4">
                            @if ($faq->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-4">
                                <a href="{{ route('faqs.edit', $faq->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-6 py-4 text-center">Belum ada data FAQ.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endsection