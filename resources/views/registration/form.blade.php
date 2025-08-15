@extends('layouts.app')

@section('content')
    <!-- Header Halaman -->
    <div class="py-16 bg-primary-700 text-white">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Formulir Pendaftaran Siswa Baru</h1>
            <p class="mt-2 opacity-80">Silakan isi semua data dengan benar dan lengkap.</p>
        </div>
    </div>

    <!-- Form Wizard -->
    <div class="py-20">
        {{-- PERUBAHAN 1: Tambahkan fungsi validasi ke x-data --}}
        <div class="container mx-auto px-6 max-w-4xl" x-data="{
            step: 1,
            validateAndNext() {
                const currentStepElement = document.getElementById(`step-${this.step}`);
                const inputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
                let allValid = true;
                
                for (const input of inputs) {
                    if (!input.checkValidity()) {
                        // Tandai field yang tidak valid (opsional, untuk styling)
                        input.classList.add('border-red-500');
                        // Tampilkan pesan error bawaan browser
                        input.reportValidity();
                        allValid = false;
                        break; // Hentikan di error pertama
                    } else {
                        input.classList.remove('border-red-500');
                    }
                }
                
                if (allValid) {
                    this.step++;
                }
            }
        }">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                
                <!-- Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-2">
                        <div class="text-sm font-medium" :class="step >= 1 ? 'text-primary-600' : 'text-gray-400'">Data Siswa</div>
                        <div class="text-sm font-medium" :class="step >= 2 ? 'text-primary-600' : 'text-gray-400'">Data Orang Tua</div>
                        <div class="text-sm font-medium" :class="step >= 3 ? 'text-primary-600' : 'text-gray-400'">Upload Berkas</div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary-600 h-2 rounded-full transition-all duration-500" :style="`width: ${step === 1 ? '15%' : (step === 2 ? '50%' : '100%')}`"></div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                        <p class="font-bold">Terjadi Kesalahan</p>
                        <p>Silakan periksa kembali semua isian pada setiap langkah.</p>
                    </div>
                @endif

                <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Step 1: Data Diri Siswa -->
                    {{-- PERUBAHAN 2: Tambahkan id pada setiap langkah --}}
                    <div x-show="step === 1" id="step-1" class="space-y-6">
                        <h3 class="text-xl font-bold text-gray-800 border-b pb-2">1. Data Diri Calon Siswa</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('name') }}" required>
                            </div>
                            <div>
                                <label for="nisn" class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                                <input type="text" name="nisn" id="nisn" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('nisn') }}" required>
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select name="gender" id="gender" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Pilih</option>
                                    <option value="Laki-laki" @selected(old('gender') == 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('gender') == 'Perempuan')>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="birth_place" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                                <input type="text" name="birth_place" id="birth_place" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('birth_place') }}" required>
                            </div>
                            <div>
                                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" name="birth_date" id="birth_date" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('birth_date') }}" required>
                            </div>
                            <div>
                                <label for="religion" class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                                <input type="text" name="religion" id="religion" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('religion') }}" required>
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                <textarea name="address" id="address" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Data Orang Tua -->
                    <div x-show="step === 2" id="step-2" class="space-y-6" style="display: none;">
                        <h3 class="text-xl font-bold text-gray-800 border-b pb-2">2. Data Orang Tua & Sekolah Asal</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="father_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                                <input type="text" name="father_name" id="father_name" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('father_name') }}" required>
                            </div>
                            <div>
                                <label for="mother_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                                <input type="text" name="mother_name" id="mother_name" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('mother_name') }}" required>
                            </div>
                            <div>
                                <label for="parent_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon Orang Tua</label>
                                <input type="text" name="parent_phone" id="parent_phone" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('parent_phone') }}" required>
                            </div>
                            <div>
                                <label for="previous_school" class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                                <input type="text" name="previous_school" id="previous_school" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" value="{{ old('previous_school') }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 3: Upload Berkas -->
                    <div x-show="step === 3" id="step-3" class="space-y-6" style="display: none;">
                        <h3 class="text-xl font-bold text-gray-800 border-b pb-2">3. Upload Dokumen</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="path_photo" class="block text-sm font-medium text-gray-700 mb-1">Pas Foto (JPG/PNG)</label>
                                <input type="file" name="path_photo" id="path_photo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" required>
                            </div>
                            <div>
                                <label for="path_birth_certificate" class="block text-sm font-medium text-gray-700 mb-1">Akta Kelahiran (PDF/JPG)</label>
                                <input type="file" name="path_birth_certificate" id="path_birth_certificate" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" required>
                            </div>
                            <div class="md:col-span-2">
                                <label for="path_family_card" class="block text-sm font-medium text-gray-700 mb-1">Kartu Keluarga (PDF/JPG)</label>
                                <input type="file" name="path_family_card" id="path_family_card" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" required>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Navigasi -->
                    <div class="mt-8 pt-6 border-t flex justify-between">
                        <button type="button" @click="step--" x-show="step > 1" class="bg-gray-200 text-gray-800 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300">Kembali</button>
                        
                        {{-- PERUBAHAN 3: Panggil fungsi validasi saat diklik --}}
                        <button type="button" @click="validateAndNext()" x-show="step < 3" class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 ml-auto">Selanjutnya</button>
                        
                        <button type="submit" x-show="step === 3" class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
