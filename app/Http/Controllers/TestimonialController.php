<?php

    namespace App\Http\Controllers;

    use App\Models\Setting;
    use App\Models\Testimonial;
    use Illuminate\Http\Request;

    class TestimonialController extends Controller
    {
        public function index()
        {
            $settings = Setting::all()->pluck('value', 'key');
            $testimonials = Testimonial::where('is_active', true)->latest()->get();
            
            return view('testimonials.index', [
                'title' => 'Testimoni Alumni',
                'settings' => $settings,
                'testimonials' => $testimonials,
            ]);
        }
    }
    