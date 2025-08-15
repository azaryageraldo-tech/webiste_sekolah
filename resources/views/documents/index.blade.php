@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold" data-aos="fade-up">Download Dokumen</h1>
            <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Unduh berkas dan dokumen penting terkait sekolah.</p>
        </div>
    </div>

    <!-- Daftar Dokumen -->
    <div class="py-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="bg-white rounded-lg shadow-lg">
                <ul class="divide-y divide-gray-200">
                    @forelse ($documents as $document)
                        <li class="p-6 flex items-center justify-between hover:bg-gray-50 transition">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">{{ $document->title }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $document->description }}</p>
                            </div>
                            <a href="{{ asset('storage/' . $document->file_path) }}" download class="ml-4 flex-shrink-0 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700">
                                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                Download
                            </a>
                        </li>
                    @empty
                        <li class="p-6 text-center text-gray-500">Belum ada dokumen yang tersedia untuk diunduh.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
