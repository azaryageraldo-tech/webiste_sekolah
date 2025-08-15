@extends('layouts.app')

@section('content')
    <div class="py-24">
        <div class="container mx-auto px-6 text-center">
            <div class="max-w-2xl mx-auto bg-white p-10 rounded-2xl shadow-lg">
                <svg class="w-16 h-16 mx-auto text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <h1 class="text-3xl font-bold text-gray-800 mt-4">Pendaftaran Berhasil!</h1>
                <p class="text-gray-600 mt-2">Terima kasih telah melakukan pendaftaran. Data Anda telah kami terima dan akan segera kami proses. Silakan pantau pengumuman selanjutnya di website ini.</p>
                <div class="mt-8">
                    <a href="{{ route('home') }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection