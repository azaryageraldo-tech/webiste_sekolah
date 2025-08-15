<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.website-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'nullable|string|max:255',
            'school_email' => 'nullable|email|max:255',
            'school_phone' => 'nullable|string|max:20',
            'school_address' => 'nullable|string',
            'social_facebook' => 'nullable|url',
            'social_instagram' => 'nullable|url',
            'social_youtube' => 'nullable|url',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'headmaster_name' => 'nullable|string|max:255',
            'headmaster_welcome' => 'nullable|string',
            'headmaster_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // <-- Tambahkan ini
        ]);

        // Simpan data teks
        foreach ($validated as $key => $value) {
            // Kecualikan file dari loop ini
            if (!in_array($key, ['school_logo', 'headmaster_photo'])) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        // Fungsi untuk memproses upload file
        $this->handleFileUpload($request, 'school_logo', 'settings');
        $this->handleFileUpload($request, 'headmaster_photo', 'settings'); // <-- Tambahkan ini

        return redirect()->back()->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    /**
     * Fungsi bantuan untuk menangani upload file.
     */
    private function handleFileUpload(Request $request, string $key, string $directory)
    {
        if ($request->hasFile($key)) {
            $oldFile = Setting::where('key', $key)->first();
            if ($oldFile && $oldFile->value) {
                Storage::disk('public')->delete($oldFile->value);
            }
            
            $path = $request->file($key)->store($directory, 'public');
            Setting::updateOrCreate(['key' => $key], ['value' => $path]);
        }
    }
}