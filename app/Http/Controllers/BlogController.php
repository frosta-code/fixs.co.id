<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('is_published', true)->orderBy('published_at', 'desc')->paginate(9);
        return view('pages.blog', compact('posts'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('pages.single-post', compact('post'));
    }

    public function singlePost()
    {
        // Direct route for /single-post fallback matching old WordPress permalink
        $post = BlogPost::where('is_published', true)->latest()->first();
        return view('pages.single-post', compact('post'));
    }
}

