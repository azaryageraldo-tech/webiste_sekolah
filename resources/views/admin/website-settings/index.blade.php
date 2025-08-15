@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Pengaturan Website</h1>
        <p class="text-gray-600 mt-1">Kelola informasi umum yang akan tampil di seluruh website.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('website-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-6">Informasi Umum</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="school_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah</label>
                            <input type="text" name="school_name" id="school_name" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['school_name'] ?? '' }}">
                        </div>
                        <div>
                            <label for="school_email" class="block text-sm font-medium text-gray-700 mb-1">Email Sekolah</label>
                            <input type="email" name="school_email" id="school_email" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['school_email'] ?? '' }}">
                        </div>
                        <div>
                            <label for="school_phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon Sekolah</label>
                            <input type="text" name="school_phone" id="school_phone" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['school_phone'] ?? '' }}">
                        </div>
                        <div>
                            <label for="school_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Sekolah</label>
                            <textarea name="school_address" id="school_address" rows="3" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm">{{ $settings['school_address'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-6">Sambutan Kepala Sekolah</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="headmaster_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kepala Sekolah</label>
                            <input type="text" name="headmaster_name" id="headmaster_name" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['headmaster_name'] ?? '' }}" placeholder="Contoh: Drs. Budi Santoso, M.Pd.">
                        </div>
                        <div>
                            <label for="headmaster_welcome" class="block text-sm font-medium text-gray-700 mb-1">Teks Sambutan</label>
                            <textarea name="headmaster_welcome" id="headmaster_welcome" rows="10" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm">{{ $settings['headmaster_welcome'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-6">Media Sosial</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="social_facebook" class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                            <input type="url" name="social_facebook" id="social_facebook" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['social_facebook'] ?? '' }}">
                        </div>
                        <div>
                            <label for="social_instagram" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                            <input type="url" name="social_instagram" id="social_instagram" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['social_instagram'] ?? '' }}">
                        </div>
                        <div>
                            <label for="social_youtube" class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                            <input type="url" name="social_youtube" id="social_youtube" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm" value="{{ $settings['social_youtube'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-1 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Logo Website</h3>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <img id="logo-preview" src="{{ isset($settings['school_logo']) ? asset('storage/' . $settings['school_logo']) : 'https://placehold.co/100x100/EBF4FF/7F9CF5?text=Logo' }}" alt="Logo preview" class="mx-auto h-24 w-24 object-contain mb-4">
                            <div class="flex text-sm text-gray-600">
                                <label for="school_logo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload file baru</span>
                                    <input id="school_logo" name="school_logo" type="file" class="sr-only" onchange="document.getElementById('logo-preview').src = window.URL.createObjectURL(this.files[0])">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Foto Kepala Sekolah</h3>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            {{-- BARIS YANG DIPERBAIKI --}}
                            <img id="headmaster-photo-preview" src="{{ isset($settings['headmaster_photo']) ? asset('storage/' . $settings['headmaster_photo']) : 'https://placehold.co/100x100/EBF4FF/7F9CF5?text=Foto' }}" alt="Foto preview" class="mx-auto h-24 w-24 object-cover rounded-full mb-4">
                            <div class="flex text-sm text-gray-600">
                                <label for="headmaster_photo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload file baru</span>
                                    <input id="headmaster_photo" name="headmaster_photo" type="file" class="sr-only" onchange="document.getElementById('headmaster-photo-preview').src = window.URL.createObjectURL(this.files[0])">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <button type="submit" class="w-full inline-flex justify-center py-3 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Simpan Semua Perubahan</button>
                </div>
            </div>
        </div>
    </form>
@endsection