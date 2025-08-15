<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Post;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data pengaturan umum
        $settings = Setting::all()->pluck('value', 'key');

        // Ambil 3 berita terbaru yang sudah dipublikasikan
        $latestPosts = Post::where('is_published', true)
                            ->where('published_at', '<=', Carbon::now())
                            ->latest('published_at')
                            ->take(3)
                            ->get();

        // Ambil 4 agenda terdekat
        $upcomingAgendas = Agenda::where('start_time', '>=', Carbon::now())
                                ->orderBy('start_time', 'asc')
                                ->take(4)
                                ->get();

        // Ambil semua banner yang aktif
        $banners = \App\Models\Banner::where('is_active', true)->latest()->get();


        // Kirim semua data ke view
        return view('welcome', compact('settings', 'latestPosts', 'upcomingAgendas', 'banners'));
    }
}