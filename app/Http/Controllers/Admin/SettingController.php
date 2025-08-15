<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil semua data setting dan ubah menjadi format key => value
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Loop melalui semua data yang dikirim dari form
        foreach ($request->except('_token') as $key => $value) {
            // Gunakan updateOrCreate untuk membuat data jika belum ada, atau update jika sudah ada
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan profil sekolah berhasil diperbarui.');
    }
}