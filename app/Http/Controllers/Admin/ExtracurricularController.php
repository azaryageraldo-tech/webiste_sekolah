<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::latest()->paginate(10);
        return view('admin.extracurriculars.index', compact('extracurriculars'));
    }

    public function create()
    {
        return view('admin.extracurriculars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coach_name' => 'required|string|max:255',
            'schedule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['photo'] = $request->file('photo')->store('extracurriculars', 'public');
        Extracurricular::create($validated);

        return redirect()->route('extracurriculars.index')->with('success', 'Data ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $extracurricular)
    {
        return view('admin.extracurriculars.edit', compact('extracurricular'));
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coach_name' => 'required|string|max:255',
            'schedule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($extracurricular->photo);
            $validated['photo'] = $request->file('photo')->store('extracurriculars', 'public');
        }

        $extracurricular->update($validated);

        return redirect()->route('extracurriculars.index')->with('success', 'Data ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        Storage::disk('public')->delete($extracurricular->photo);
        $extracurricular->delete();
        return redirect()->route('extracurriculars.index')->with('success', 'Data ekstrakurikuler berhasil dihapus.');
    }
}