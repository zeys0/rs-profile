<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VideoController extends Controller
{
    public function index(): View
    {
        $videos = Video::latest()->paginate(5);
        return view('admin.videos', compact('videos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url',
            'is_active' => 'required|boolean',
        ]);

        $validated['embed_url'] = $this->getYoutubeEmbedUrl($request->youtube_url);

        Video::create($validated);
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan!');
    }

    public function edit(Video $video)
    {
        return response()->json($video);
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url',
            'is_active' => 'required|boolean',
        ]);

        $validated['embed_url'] = $this->getYoutubeEmbedUrl($request->youtube_url);

        $video->update($validated);
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diperbarui!');
    }

    public function destroy(Video $video): RedirectResponse
    {
        $video->delete();
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil dihapus!');
    }

    // Fungsi helper untuk mengubah URL YouTube menjadi URL embed
    private function getYoutubeEmbedUrl($url)
    {
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
        $youtube_id = $match[1] ?? null;
        return 'https://www.youtube.com/embed/' . $youtube_id;
    }
}