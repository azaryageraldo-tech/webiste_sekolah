@extends('layouts.admin')
    @section('content')
        <div class="mb-8"><h1 class="text-3xl font-bold text-gray-800">Edit FAQ</h1></div>
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <form action="{{ route('faqs.update', $faq->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div>
                        <label for="question" class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                        <textarea name="question" id="question" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>{{ old('question', $faq->question) }}</textarea>
                    </div>
                    <div>
                        <label for="answer" class="block text-sm font-medium text-gray-700 mb-1">Jawaban</label>
                        <textarea name="answer" id="answer" rows="6" class="block w-full px-3 py-2 border border-gray-300 rounded-md" required>{{ old('answer', $faq->answer) }}</textarea>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" class="h-4 w-4 text-indigo-600 border-gray-300 rounded" @checked(old('is_active', $faq->is_active))>
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">Aktifkan dan tampilkan di halaman publik</label>
                    </div>
                </div>
                <div class="mt-8 pt-5 border-t flex justify-end">
                    <a href="{{ route('faqs.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md mr-2">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Update</button>
                </div>
            </form>
        </div>
    @endsection