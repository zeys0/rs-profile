<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    public function index()
    {
        $specialties = Specialty::latest()->paginate(10);
        return view('admin.specialties', compact('specialties'));
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:specialties,name',
        'is_active' => 'required|boolean', // Tambahkan validasi
    ]);
    Specialty::create($validated);
    return back()->with('success', 'Spesialisasi berhasil ditambahkan.');
    }

    public function update(Request $request, Specialty $specialty)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:specialties,name,' . $specialty->id,
        'is_active' => 'required|boolean', // Tambahkan validasi
    ]);
    $specialty->update($validated);
    return back()->with('success', 'Spesialisasi berhasil diperbarui.');
    }

    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
        return back()->with('success', 'Spesialisasi berhasil dihapus.');
    }
}