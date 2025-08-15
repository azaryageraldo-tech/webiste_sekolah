@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold" data-aos="fade-up">Ekstrakurikuler</h1>
            <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Kembangkan minat dan bakatmu bersama kami.</p>
        </div>
    </div>

    <!-- Daftar Ekstrakurikuler -->
    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($extracurriculars as $index => $item)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <img class="h-64 w-full object-cover" src="{{ asset('storage/' . $item->photo) }}" alt="Foto {{ $item->name }}">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-gray-800">{{ $item->name }}</h3>
                            <p class="mt-2 text-sm text-gray-600"><span class="font-semibold">Pembina:</span> {{ $item->coach_name }}</p>
                            <p class="text-sm text-gray-600"><span class="font-semibold">Jadwal:</span> {{ $item->schedule }}</p>
                            <p class="mt-4 text-gray-700 text-sm">
                                {{ $item->description }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Data ekstrakurikuler belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection