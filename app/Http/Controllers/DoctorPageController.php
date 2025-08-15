<?php

namespace App\Http\Controllers;
use App\Models\Specialty;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorPageController extends Controller
{
    // Method untuk menampilkan detail satu dokter
    public function show(Doctor $doctor): View
    {
        // Mengambil dokter lain dengan spesialisasi yang sama untuk sidebar
        $relatedDoctors = Doctor::where('is_active', true)
                                ->where('specialty_id', $doctor->specialty_id)
                                ->where('id', '!=', $doctor->id)
                                ->take(4)
                                ->get();
        
        $specialties = Specialty::all();
        return view('doctor.detail-doctor', compact('doctor', 'relatedDoctors', 'specialties' ));
    }
}