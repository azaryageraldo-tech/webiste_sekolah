<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Facility;

class SchoolProfileController extends Controller
{
    /**
     * Menampilkan halaman Visi, Misi, dan Sejarah.
     */
    public function visionMission()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('school-profile.vision-mission', [
            'title' => 'Visi, Misi & Sejarah',
            'settings' => $settings,
        ]);
    }

    /**
     * Menampilkan halaman daftar Guru & Staf.
     */
    public function teachers()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $teachers = Teacher::latest()->paginate(12); // 12 guru per halaman

        return view('school-profile.teachers', [
            'title' => 'Guru & Staf',
            'settings' => $settings,
            'teachers' => $teachers,
        ]);
    }

    public function facilities()
{
    $settings = \App\Models\Setting::all()->pluck('value', 'key');
    $facilities = Facility::latest()->get();

    return view('school-profile.facilities', [
        'title' => 'Fasilitas Sekolah',
        'settings' => $settings,
        'facilities' => $facilities,
    ]);
}
}