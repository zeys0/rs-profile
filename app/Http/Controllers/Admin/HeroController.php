<?php

namespace App\Http\Controllers\Admin;
use App\Models\Hero;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class HeroController extends Controller
{
    public function heroUpload(): View
    {
        // Mengambil data dengan paginasi
        $heroes = Hero::latest()->paginate(5);   
        return view('admin.hero-uploads', compact('heroes'));
    }

     public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Ambil file yang diupload
            $image = $request->file('image');
            
            // Buat nama file baru yang unik: img-hero-[timestamp].[ekstensi asli]
            $fileName = 'img-hero-' . time() . '.' . $image->getClientOriginalExtension();
            
            // Simpan gambar dengan nama baru ke folder public/storage/heroes
            $path = $image->storeAs('heroes', $fileName, 'public');
            
            // Simpan path lengkap ke array yang akan disimpan di database
            $validated['image'] = $path;
        }

        // 3. Simpan data ke database
        Hero::create($validated);

        // 4. Kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.hero-uploads')->with('success', 'Hero section berhasil ditambahkan!');
    }

    public function edit(Hero $hero)
{
    // Method ini akan mengembalikan data sebagai JSON untuk di-fetch oleh Alpine.js
    return response()->json($hero);
}

public function update(Request $request, Hero $hero): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_active' => 'required|boolean'
        ]);

        if ($request->hasFile('image')) {
            // Baris ini sekarang akan berfungsi
            Storage::disk('public')->delete($hero->image);

            $fileName = 'img-hero-' . time() . '.' . $request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->storeAs('heroes', $fileName, 'public');
            $validated['image'] = $path;
        }

        $hero->update($validated);
        return redirect()->route('admin.hero-uploads')->with('success', 'Hero section berhasil diperbarui!');
    }

public function destroy(Hero $hero): RedirectResponse
{
    $hero->delete(); // Ini akan melakukan soft delete
    return redirect()->route('admin.hero-uploads')->with('success', 'Hero section berhasil dihapus!');
}
}