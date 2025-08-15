<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function Blog(): View
    {
        $posts = Post::where('is_published', true)->latest()->paginate(6); // Ambil 6 post per halaman
        return view('news.news-page', compact('posts')); // Arahkan ke view baru
    }

    public function show(Post $post): View
    {
    // Ambil 4 berita terbaru lainnya untuk sidebar
    $latestPosts = Post::where('is_published', true)
                        ->where('id', '!=', $post->id) // Abaikan post yang sedang dibuka
                        ->latest()
                        ->take(4)
                        ->get();

    return view('news.show', compact('post', 'latestPosts'));
    }
}