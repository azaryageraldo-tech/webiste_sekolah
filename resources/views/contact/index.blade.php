@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold" data-aos="fade-up">Hubungi Kami</h1>
            <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami.</p>
        </div>
    </div>

    <!-- Konten Kontak -->
    <div class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Card Alamat -->
                <div class="bg-white p-8 rounded-lg shadow-md text-center" data-aos="fade-up">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Alamat</h3>
                    <p class="mt-2 text-gray-600">{{ $settings['school_address'] ?? 'Alamat belum diatur.' }}</p>
                </div>
                <!-- Card Email -->
                <div class="bg-white p-8 rounded-lg shadow-md text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Email</h3>
                    <a href="mailto:{{ $settings['school_email'] ?? '#' }}" class="mt-2 text-primary-600 hover:underline">{{ $settings['school_email'] ?? 'Email belum diatur.' }}</a>
                </div>
                <!-- Card Telepon -->
                <div class="bg-white p-8 rounded-lg shadow-md text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-primary-100 text-primary-600 mx-auto mb-4">
                         <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Telepon</h3>
                    <p class="mt-2 text-gray-600">{{ $settings['school_phone'] ?? 'Telepon belum diatur.' }}</p>
                </div>
            </div>

            <!-- Peta -->
            <div class="mt-16 rounded-lg shadow-xl overflow-hidden h-96" data-aos="fade-up">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.346304899558!2d104.793211!3d-3.21078!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b9f9e5f3a02c3%3A0x23a31f5f3e4e412e!2sSMA%20Negeri%201%20Palembang!5e0!3m2!1sen!2sid!4v1663152281001!5m2!1sen!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Form Saran & Kritik -->
    <div class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 max-w-4xl" data-aos="fade-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Kirimkan Pesan, Saran, atau Kritik</h2>
                <p class="text-gray-600 mt-2">Masukan Anda sangat berharga untuk kemajuan sekolah kami.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Anda</label>
                            <input type="text" name="name" id="name" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Anda</label>
                            <input type="email" name="email" id="email" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div class="md:col-span-2">
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subjek Pesan</label>
                            <input type="text" name="subject" id="subject" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div class="md:col-span-2">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Isi Pesan</label>
                            <textarea name="message" id="message" rows="5" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required></textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
