    @extends('layouts.app')

    @section('content')
        <!-- Header Halaman -->
        <div class="py-16 bg-primary-700 text-white">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-4xl font-bold" data-aos="fade-up">FAQ (Pertanyaan Umum)</h1>
                <p class="mt-2 opacity-80" data-aos="fade-up" data-aos-delay="100">Temukan jawaban atas pertanyaan yang paling sering diajukan.</p>
            </div>
        </div>

        <!-- Daftar FAQ Accordion -->
        <div class="py-20 bg-gray-50">
            <div class="container mx-auto px-6 max-w-4xl">
                <div class="space-y-4" x-data="{ open: 1 }">
                    @forelse ($faqs as $faq)
                        <div class="bg-white rounded-lg shadow-md" data-aos="fade-up">
                            <button @click="open = (open === {{ $faq->id }} ? null : {{ $faq->id }})" class="w-full flex justify-between items-center p-6 text-left">
                                <h3 class="font-semibold text-lg text-gray-800">{{ $faq->question }}</h3>
                                <svg class="w-6 h-6 text-primary-600 transform transition-transform" :class="{'rotate-180': open === {{ $faq->id }}}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="open === {{ $faq->id }}" x-collapse class="px-6 pb-6">
                                <div class="prose max-w-none text-gray-600">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Belum ada FAQ yang ditambahkan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endsection
    