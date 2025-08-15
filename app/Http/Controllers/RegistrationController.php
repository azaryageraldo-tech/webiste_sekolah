<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Menampilkan halaman formulir pendaftaran.
     */
    public function create()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('registration.form', [
            'title' => 'Pendaftaran Siswa Baru',
            'settings' => $settings,
        ]);
    }

    /**
     * Menyimpan data pendaftaran baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi semua input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:student_registrations,nisn',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'religion' => 'required|string|max:255',
            'address' => 'required|string',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'previous_school' => 'required|string|max:255',
            'path_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'path_birth_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'path_family_card' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // 2. Proses upload file
        $validated['path_photo'] = $request->file('path_photo')->store('registrations/photos', 'public');
        $validated['path_birth_certificate'] = $request->file('path_birth_certificate')->store('registrations/documents', 'public');
        $validated['path_family_card'] = $request->file('path_family_card')->store('registrations/documents', 'public');

        // 3. Simpan data ke database
        StudentRegistration::create($validated);

        // 4. Redirect ke halaman sukses
        return redirect()->route('registration.success');
    }

    /**
     * Menampilkan halaman sukses setelah pendaftaran.
     */
    public function success()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('registration.success', [
            'title' => 'Pendaftaran Berhasil',
            'settings' => $settings,
        ]);
    }
}