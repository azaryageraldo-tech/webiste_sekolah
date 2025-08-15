@extends('layouts.app')

@section('content')
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Profil Sekolah</h1>
            <p class="mt-2 opacity-80">Visi, Misi, dan Sejarah singkat sekolah kami.</p>
        </div>
    </div>

    <div class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 max-w-5xl space-y-16">
            <div class="bg-white p-8 rounded-lg shadow-md flex items-start space-x-6">
                <div class="flex-shrink-0 bg-primary-100 text-primary-600 p-4 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Visi</h2>
                    <div class="prose max-w-none text-gray-600">
                        {!! $settings['visi'] ?? '<p>Visi sekolah belum diatur.</p>' !!}
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-lg shadow-md flex items-start space-x-6">
                <div class="flex-shrink-0 bg-primary-100 text-primary-600 p-4 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Misi</h2>
                    <div class="prose max-w-none text-gray-600">
                        {!! $settings['misi'] ?? '<ul><li>Misi sekolah belum diatur.</li></ul>' !!}
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-lg shadow-md flex items-start space-x-6">
                <div class="flex-shrink-0 bg-primary-100 text-primary-600 p-4 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Sejarah Singkat</h2>
                    <div class="prose max-w-none text-gray-600 text-justify">
                        {!! $settings['sejarah'] ?? '<p>Sejarah sekolah belum diatur.</p>' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection