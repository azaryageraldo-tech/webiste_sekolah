@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold" data-aos="fade-up">Fasilitas Sekolah</h1>
            <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Lingkungan belajar yang didukung oleh fasilitas modern dan memadai.</p>
        </div>
    </div>

    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($facilities as $index => $facility)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <img class="h-64 w-full object-cover" src="{{ asset('storage/' . $facility->photo) }}" alt="Foto {{ $facility->name }}">
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-gray-800">{{ $facility->name }}</h3>
                            <p class="mt-2 text-gray-600 text-sm">
                                {{ $facility->description }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Data fasilitas belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection