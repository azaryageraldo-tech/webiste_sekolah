@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('registrations.index') }}" class="text-sm text-blue-600 hover:underline mb-2 inline-flex items-center">
            <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            Kembali ke Daftar Pendaftar
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Kolom Kiri: Profil & Aksi -->
        <div class="xl:col-span-1 space-y-8">
            <!-- Kartu Profil -->
            <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
                <img class="h-32 w-32 rounded-full object-cover mx-auto" src="{{ $registration->path_photo ? asset('storage/' . $registration->path_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($registration->name) . '&background=random&size=128' }}" alt="Foto {{ $registration->name }}">
                <h1 class="text-2xl font-bold text-gray-900 mt-4">{{ $registration->name }}</h1>
                <p class="text-gray-600">NISN: {{ $registration->nisn }}</p>
                @php
                    $statusClasses = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'verified' => 'bg-blue-100 text-blue-800',
                        'accepted' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                    ];
                @endphp
                <div class="mt-4">
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $statusClasses[$registration->status] ?? 'bg-gray-100 text-gray-800' }}">
                        Status: {{ ucfirst($registration->status) }}
                    </span>
                </div>
            </div>

            <!-- Kartu Aksi -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Verifikasi & Aksi</h3>
                <form action="{{ route('registrations.updateStatus', $registration->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Ubah Status Pendaftaran</label>
                        <select id="status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="pending" @selected($registration->status == 'pending')>Pending</option>
                            <option value="verified" @selected($registration->status == 'verified')>Dokumen Terverifikasi</option>
                            <option value="accepted" @selected($registration->status == 'accepted')>Diterima</option>
                            <option value="rejected" @selected($registration->status == 'rejected')>Ditolak</option>
                        </select>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">Update Status</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Informasi -->
        <div class="xl:col-span-2 space-y-8">
            <!-- Kartu Detail Informasi -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-6">Detail Informasi Pendaftar</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6 text-sm">
                    <div class="sm:col-span-2 font-semibold text-gray-600 uppercase tracking-wide">Data Diri</div>
                    <div>
                        <dt class="font-medium text-gray-500">Jenis Kelamin</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->gender }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Tempat, Tanggal Lahir</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->birth_place }}, {{ $registration->birth_date->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Agama</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->religion }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-gray-500">Alamat</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->address }}</dd>
                    </div>
                    
                    <div class="sm:col-span-2 pt-6 border-t mt-2 font-semibold text-gray-600 uppercase tracking-wide">Data Orang Tua</div>
                    <div>
                        <dt class="font-medium text-gray-500">Nama Ayah</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->father_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Nama Ibu</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->mother_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">No. Telepon</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->parent_phone }}</dd>
                    </div>
                    
                    <div class="sm:col-span-2 pt-6 border-t mt-2 font-semibold text-gray-600 uppercase tracking-wide">Data Sekolah Asal</div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-gray-500">Nama Sekolah</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $registration->previous_school }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Kartu Dokumen -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 border-b pb-3 mb-6">Dokumen Terlampir</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ $registration->path_photo ? asset('storage/' . $registration->path_photo) : '#' }}" target="_blank" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-center">
                        <svg class="w-10 h-10 mx-auto text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        <span class="mt-2 block text-sm font-medium text-gray-800">Pas Foto</span>
                    </a>
                    <a href="{{ $registration->path_birth_certificate ? asset('storage/' . $registration->path_birth_certificate) : '#' }}" target="_blank" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-center">
                        <svg class="w-10 h-10 mx-auto text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                        <span class="mt-2 block text-sm font-medium text-gray-800">Akta Kelahiran</span>
                    </a>
                    <a href="{{ $registration->path_family_card ? asset('storage/' . $registration->path_family_card) : '#' }}" target="_blank" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-center">
                        <svg class="w-10 h-10 mx-auto text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m-7.5-2.962a3.752 3.752 0 01-4.498 2.074A3.752 3.752 0 019.75 12.25c0-1.561-.983-2.9-2.474-3.416m12.042 1.952a3.752 3.752 0 01-4.498-2.074A3.752 3.752 0 0118.25 12.25c0 1.561.983 2.9 2.474 3.416M12 12.25c0-1.561-.983-2.9-2.474-3.416M12 12.25c0 1.561.983 2.9 2.474 3.416M12 12.25v-2.062c0-1.035.836-1.875 1.875-1.875h.375c1.039 0 1.875.84 1.875 1.875v2.062" /></svg>
                        <span class="mt-2 block text-sm font-medium text-gray-800">Kartu Keluarga</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection