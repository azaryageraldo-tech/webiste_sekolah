<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Setting;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Menampilkan halaman daftar semua album.
     */
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $albums = Album::with('photos')->latest()->paginate(12);

        return view('gallery.index', [
            'title' => 'Galeri',
            'settings' => $settings,
            'albums' => $albums,
        ]);
    }

    /**
     * Menampilkan halaman detail satu album.
     */
    public function show(Album $album)
    {
        $settings = Setting::all()->pluck('value', 'key');
        $album->load('photos'); // Eager load foto untuk album ini

        return view('gallery.show', [
            'title' => 'Galeri: ' . $album->title,
            'settings' => $settings,
            'album' => $album,
        ]);
    }
}