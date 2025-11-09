<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 6 postingan terbaru
        $posts = Post::latest()->take(6)->get();
        return view('home', compact('posts'));
    }
}
