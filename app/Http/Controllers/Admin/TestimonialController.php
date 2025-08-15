<?php

    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use App\Models\Testimonial;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;

    class TestimonialController extends Controller
    {
        public function index()
        {
            $testimonials = Testimonial::latest()->paginate(10);
            return view('admin.testimonials.index', compact('testimonials'));
        }

        public function create()
        {
            return view('admin.testimonials.create');
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'graduation_year' => 'required|string|max:4',
                'content' => 'required|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $validated['is_active'] = $request->has('is_active');

            if ($request->hasFile('photo')) {
                $validated['photo'] = $request->file('photo')->store('testimonials', 'public');
            }

            Testimonial::create($validated);

            return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
        }

        public function edit(Testimonial $testimonial)
        {
            return view('admin.testimonials.edit', compact('testimonial'));
        }

        public function update(Request $request, Testimonial $testimonial)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'graduation_year' => 'required|string|max:4',
                'content' => 'required|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $validated['is_active'] = $request->has('is_active');

            if ($request->hasFile('photo')) {
                if ($testimonial->photo) {
                    Storage::disk('public')->delete($testimonial->photo);
                }
                $validated['photo'] = $request->file('photo')->store('testimonials', 'public');
            }

            $testimonial->update($validated);

            return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
        }

        public function destroy(Testimonial $testimonial)
        {
            if ($testimonial->photo) {
                Storage::disk('public')->delete($testimonial->photo);
            }
            $testimonial->delete();
            return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
        }
    }
    