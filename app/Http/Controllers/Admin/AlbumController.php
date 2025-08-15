<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // PERUBAHAN DI SINI: Tambahkan with('photos')
        // Ini akan mengambil semua album beserta relasi foto-fotonya
        $albums = Album::with('photos')->latest()->paginate(12);
        return view('admin.albums.index', compact('albums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.albums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Album::create($validated);

        return redirect()->route('albums.index')->with('success', 'Album berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Album $album)
    {
        $album->load('photos');
        return view('admin.albums.show', compact('album'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Album $album)
    {
        return view('admin.albums.edit', compact('album'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $album->update($validated);

        return redirect()->route('albums.index')->with('success', 'Album berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Album $album)
    {
        Storage::disk('public')->deleteDirectory('galleries/' . $album->id);
        $album->delete();
        return redirect()->route('albums.index')->with('success', 'Album dan semua isinya berhasil dihapus.');
    }
}