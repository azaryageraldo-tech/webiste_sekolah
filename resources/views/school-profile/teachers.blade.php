@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Guru & Staf</h1>
            <p class="mt-2 opacity-80">Tenaga pendidik dan kependidikan profesional kami.</p>
        </div>
    </div>

    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse ($teachers as $teacher)
                    <div class="bg-white rounded-lg shadow-lg text-center overflow-hidden group">
                        <div class="py-8 px-4">
                            <img class="w-32 h-32 rounded-full mx-auto object-cover mb-4 ring-4 ring-primary-100 group-hover:ring-primary-300 transition-all duration-300" 
                                src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($teacher->name) . '&background=dcfce7&color=166534' }}" 
                                alt="Foto {{ $teacher->name }}">
                            <h3 class="text-xl font-bold text-gray-800">{{ $teacher->name }}</h3>
                            <p class="text-primary-600 font-medium">{{ $teacher->position }}</p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">Data guru dan staf belum tersedia.</p>
                @endforelse
            </div>
            <div class="mt-12">
                {{ $teachers->links() }}
            </div>
        </div>
    </div>
@endsection