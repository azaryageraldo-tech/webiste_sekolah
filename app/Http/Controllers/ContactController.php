<?php

    namespace App\Http\Controllers;

    use App\Models\Feedback;
    use App\Models\Setting;
    use Illuminate\Http\Request;

    class ContactController extends Controller
    {
        public function index()
        {
            $settings = Setting::all()->pluck('value', 'key');
            return view('contact.index', [
                'title' => 'Kontak Kami',
                'settings' => $settings,
            ]);
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);

            Feedback::create($validated);

            return redirect()->route('contact.index')->with('success', 'Terima kasih! Pesan Anda telah berhasil kami terima.');
        }
    }
    