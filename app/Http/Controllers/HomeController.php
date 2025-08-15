<?php

// PERBAIKAN: Hapus tanda hubung dari namespace
namespace App\Http\Controllers;
use App\Models\Specialty;
use App\Models\Doctor;
use App\Models\Hero; // Jangan lupa import model Hero
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Post; // Import model Post
use App\Models\Video; // Import model Post
class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Ambil semua hero yang statusnya aktif, urutkan dari yang terbaru
        $heroesData = Hero::where('is_active', true)->latest()->get();

        // 2. Format data agar sesuai dengan kebutuhan Alpine.js (id, url, alt, title, subtitle)
        $heroes = $heroesData->map(function ($hero) {
            return [
                'id' => $hero->id,
                'url' => asset('storage/' . $hero->image), // Membuat URL lengkap ke gambar
                'alt' => $hero->title,
            ];
        });

        $latestPosts = Post::where('is_published', true)
                            ->latest()
                            ->take(3)
                            ->get();

        
        $latestVideos = Video::where('is_active', true)
                               ->latest()
                               ->take(2)
                               ->get();

         // TAMBAHKAN INI
        // Ambil semua spesialisasi yang aktif
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        
        // Ambil semua dokter yang aktif (hanya kolom yang dibutuhkan)
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug', 'specialty_id']);
        // 3. Kirim data yang sudah diformat ke view
        return view('home', compact('heroes', 'latestPosts', 'latestVideos', 'specialties', 'doctors'));
    }
}