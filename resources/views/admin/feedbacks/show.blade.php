@extends('layouts.admin')
    @section('content')
        <div class="mb-6">
            <a href="{{ route('feedbacks.index') }}" class="text-sm text-blue-600 hover:underline inline-flex items-center">
                <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                Kembali ke Kotak Masuk
            </a>
        </div>
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="border-b pb-4 mb-4">
                <h1 class="text-2xl font-bold text-gray-900">{{ $feedback->subject }}</h1>
                <div class="mt-2 text-sm text-gray-500">
                    <p><strong>Dari:</strong> {{ $feedback->name }} ({{ $feedback->email }})</p>
                    <p><strong>Tanggal:</strong> {{ $feedback->created_at->format('d F Y, H:i') }}</p>
                </div>
            </div>
            <div class="prose max-w-none text-gray-700">
                {!! nl2br(e($feedback->message)) !!}
            </div>
        </div>
    @endsection