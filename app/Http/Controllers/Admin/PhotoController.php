<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function store(Request $request, Album $album)
    {
        $request->validate([
            'media' => 'required|array',
            'media.*' => 'required|file|mimes:jpg,jpeg,png,mp4,mov|max:20480', // Max 20MB per file
        ]);

        foreach ($request->file('media') as $file) {
            $path = $file->store('galleries/' . $album->id, 'public');
            $type = Str::startsWith($file->getMimeType(), 'video') ? 'video' : 'photo';

            $album->photos()->create([
                'path' => $path,
                'type' => $type,
            ]);
        }

        return redirect()->back()->with('success', 'Media berhasil diupload.');
    }

    public function destroy(Photo $photo)
    {
        // Hapus file dari storage
        Storage::disk('public')->delete($photo->path);

        // Hapus record dari database
        $photo->delete();

        return redirect()->back()->with('success', 'Media berhasil dihapus.');
    }
}