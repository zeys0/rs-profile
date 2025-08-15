<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\SpecialtyController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\DoctorPageController;


Route::get('/dashboard', function () {
    return view('admin.home');
})->middleware(['auth', 'verified'])->name('dashboard');


// ROUTE HERO-SECTION
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/hero', [HeroController::class, 'heroUpload'])->name('admin.hero-uploads');
    Route::post('/dashboard/hero', [HeroController::class, 'store'])->name('admin.hero-uploads.store');

    // Rute untuk menampilkan data edit (via Fetch API)
    Route::get('/dashboard/hero/{hero}/edit', [HeroController::class, 'edit'])->name('admin.hero-uploads.edit');
    // Rute untuk memproses update
    Route::put('/dashboard/hero/{hero}', [HeroController::class, 'update'])->name('admin.hero-uploads.update');
    // Rute untuk menghapus (soft delete)
    Route::delete('/dashboard/hero/{hero}', [HeroController::class, 'destroy'])->name('admin.hero-uploads.destroy');
});



Route::middleware('auth')->group(function () {
   
    Route::resource('/dashboard/posts', PostController::class)->names('admin.blog-posts');
});



Route::middleware('auth')->group(function () {
    
    Route::resource('/dashboard/videos', VideoController::class)->names('admin.videos');
});


// ROUTE PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware('auth')->group(function () {
    Route::resource('/dashboard/specialties', SpecialtyController::class)->names('dashboard.specialties');
});



Route::middleware('auth')->group(function () {

    Route::resource('/dashboard/doctors', DoctorController::class)->names('dashboard.doctors');
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [BlogController::class, 'Blog'])->name('news.blog');
Route::get('/berita/{post}', [BlogController::class, 'show'])->name('news.show');

Route::get('/tentang-kami', fn() => view('about'))->name('about');



// Rute untuk halaman daftar semua dokter (opsional, tapi bagus untuk dimiliki)
Route::get('/doctors', [DoctorPageController::class, 'index'])->name('doctors.index');
// Rute untuk menampilkan detail satu dokter
Route::get('/doctors/{doctor:slug}', [DoctorPageController::class, 'show'])->name('doctors.show');


Route::get('/cari-dokter', function () {
    return view('doctor.doctor-main');
});
Route::get('/detail-dokter', function () {
    return view('doctor.detail-doctor');
});
Route::get('/list', function () {
    return view('services.service-detail');
});

Route::get('/tes', function () {
    return view('register');
});

Route::get('/berita/detail', fn () => view('news-detail')) -> name('newsDetail'); 

