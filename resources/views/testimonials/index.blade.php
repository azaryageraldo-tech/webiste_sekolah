    @extends('layouts.app')

    @section('content')
        <!-- Header Halaman -->
        <div class="py-16 bg-primary-700 text-white">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-4xl font-bold" data-aos="fade-up">Testimoni Alumni</h1>
                <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Kisah sukses dan pengalaman dari para alumni kebanggaan kami.</p>
            </div>
        </div>

        <!-- Daftar Testimoni -->
        <div class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse ($testimonials as $index => $testimonial)
                        <div class="bg-white rounded-lg shadow-lg p-8 flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <img class="w-24 h-24 rounded-full object-cover mb-5 ring-4 ring-primary-200" 
                                src="{{ $testimonial->photo ? asset('storage/' . $testimonial->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->name) . '&background=dcfce7&color=166534' }}" 
                                alt="Foto {{ $testimonial->name }}">
                            <blockquote class="text-gray-600 italic flex-grow">
                                "{{ $testimonial->content }}"
                            </blockquote>
                            <div class="mt-6">
                                <h4 class="font-bold text-lg text-gray-800">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-gray-500">Lulusan Tahun {{ $testimonial->graduation_year }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-full text-center text-gray-500">Belum ada testimoni untuk ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endsection
    