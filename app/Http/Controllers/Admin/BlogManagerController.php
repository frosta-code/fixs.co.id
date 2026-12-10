<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogPost;
use Illuminate\Support\Str;

class BlogManagerController extends Controller
{
    public function index()
    {
        $posts = BlogPost::latest()->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.form', ['post' => new BlogPost()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = '/assets/images/Untitled-2-2.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'blog_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        BlogPost::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'image' => $imagePath,
            'author' => auth()->user()->name ?? 'Admin Fixs',
            'published_at' => now(),
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Artikel blog baru berhasil dipublikasikan!');
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('admin.blog.form', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = $post->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'blog_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'image' => $imagePath,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Artikel blog berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Artikel blog berhasil dihapus!');
    }
}

