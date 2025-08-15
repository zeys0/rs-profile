<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with('specialty')->latest()->paginate(2);
        $specialties = Specialty::where('is_active', true)->orderBy('name')->get();
        return view('admin.doctors', compact('doctors', 'specialties'));
    }

    public function store(Request $request): RedirectResponse
    {
        // PERBAIKAN: Validasi disesuaikan untuk data Dokter
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty_id' => 'required|exists:specialties,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'required|string',
            'schedule' => 'required|json',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
        $image = $request->file('photo');
        $fileName = 'img-doctor-' . time() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('doctors', $fileName, 'public');
        $validated['photo'] = $path;
        }

        $validated['schedule'] = json_decode($request->schedule, true);

        // PERBAIKAN: Menyimpan ke model Doctor, bukan Specialty
        Doctor::create($validated);
        
        // PERBAIKAN: Pesan sukses disesuaikan
        return redirect()->route('dashboard.doctors.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        return response()->json($doctor);
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        // PERBAIKAN: Validasi disesuaikan untuk update Dokter
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty_id' => 'required|exists:specialties,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'required|string',
            'schedule' => 'required|json',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
        if ($doctor->photo) {
            Storage::disk('public')->delete($doctor->photo);
        }
        $image = $request->file('photo');
        $fileName = 'img-doctor-' . time() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('doctors', $fileName, 'public');
        $validated['photo'] = $path;
        }

        $validated['schedule'] = json_decode($request->schedule, true);

        // PERBAIKAN: Mengupdate data dokter yang benar
        $doctor->update($validated);
        
        // PERBAIKAN: Pesan sukses disesuaikan
        return redirect()->route('dashboard.doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        // Hapus foto dari storage jika ada
        if ($doctor->photo) {
            Storage::disk('public')->delete($doctor->photo);
        }
        $doctor->delete();
        return redirect()->route('dashboard.doctors.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}