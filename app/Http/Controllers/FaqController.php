<?php

    namespace App\Http\Controllers;

    use App\Models\Faq;
    use App\Models\Setting;
    use Illuminate\Http\Request;

    class FaqController extends Controller
    {
        public function index()
        {
            $settings = Setting::all()->pluck('value', 'key');
            $faqs = Faq::where('is_active', true)->latest()->get();
            
            return view('faqs.index', [
                'title' => 'FAQ (Pertanyaan Umum)',
                'settings' => $settings,
                'faqs' => $faqs,
            ]);
        }
    }
    