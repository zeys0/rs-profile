<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.blog-posts', compact('posts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_published' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = 'img-blog-' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('posts', $fileName, 'public');
            $validated['image'] = $path;
        }

        $validated['user_id'] = auth()->id();

        // --- LOGIKA SLUG UNIK OTOMATIS ---
        $slug = Str::slug($request->title);
        $count = 1;
        $originalSlug = $slug;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $validated['slug'] = $slug;
        // --- AKHIR LOGIKA ---

        Post::create($validated);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Postingan berhasil dibuat!');
    }

    public function edit(Post $post)
    {
        return response()->json($post);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_published' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $image = $request->file('image');
            $fileName = 'img-blog-' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('posts', $fileName, 'public');
            $validated['image'] = $path;
        }

        // --- LOGIKA SLUG UNIK OTOMATIS SAAT UPDATE ---
        $slug = Str::slug($request->title);
        if ($post->slug !== $slug) {
            $count = 1;
            $originalSlug = $slug;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
        }
        // --- AKHIR LOGIKA ---

        $post->update($validated);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Postingan berhasil diperbarui!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return redirect()->route('admin.blog-posts.index')->with('success', 'Postingan berhasil dihapus!');
    }
}