<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'banner_file' => 'required|file|mimes:jpg,jpeg,png,mp4,mov|max:20480', // Max 20MB
        ]);

        $file = $request->file('banner_file');
        $path = $file->store('banners', 'public');
        $type = Str::startsWith($file->getMimeType(), 'video') ? 'video' : 'image';

        Banner::create([
            'file_path' => $path,
            'file_type' => $type,
        ]);

        return redirect()->route('banners.index')->with('success', 'Banner berhasil diupload.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->file_path);
        $banner->delete();
        return redirect()->route('banners.index')->with('success', 'Banner berhasil dihapus.');
    }
}