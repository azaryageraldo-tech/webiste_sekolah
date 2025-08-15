<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Post;
use App\Models\StudentRegistration;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Angka
        $stats = [
            'pending_registrants' => StudentRegistration::where('status', 'pending')->count(),
            'total_posts' => Post::count(),
            'total_teachers' => Teacher::count(),
        ];

        // Pendaftar Terbaru
        $latestRegistrants = StudentRegistration::latest()->take(5)->get();

        // Agenda Terdekat
        $upcomingAgendas = Agenda::where('start_time', '>=', Carbon::now())
                                ->orderBy('start_time', 'asc')
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact('stats', 'latestRegistrants', 'upcomingAgendas'));
    }
}