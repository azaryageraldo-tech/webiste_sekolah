<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Menampilkan halaman daftar semua berita.
     */
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');

        $posts = Post::where('is_published', true)
                    ->where('published_at', '<=', Carbon::now())
                    ->latest('published_at')
                    ->paginate(9); // 9 berita per halaman

        return view('posts.index', [
            'title' => 'Berita & Pengumuman',
            'settings' => $settings,
            'posts' => $posts
        ]);
    }

    /**
     * Menampilkan halaman detail satu berita.
     */
    public function show(Post $post)
    {
        // Pastikan hanya post yang sudah dipublish yang bisa diakses
        if (!$post->is_published || $post->published_at > Carbon::now()) {
            abort(404);
        }

        $settings = Setting::all()->pluck('value', 'key');

        return view('posts.show', [
            'title' => $post->title,
            'settings' => $settings,
            'post' => $post
        ]);
    }
}