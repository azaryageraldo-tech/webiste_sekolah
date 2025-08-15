<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Setting;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $extracurriculars = Extracurricular::latest()->get();

        return view('extracurriculars.index', [
            'title' => 'Ekstrakurikuler',
            'settings' => $settings,
            'extracurriculars' => $extracurriculars,
        ]);
    }
}