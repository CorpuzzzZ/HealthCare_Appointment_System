<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display list of doctors with search and filter
     */
    public function index(Request $request)
    {
        $query = Doctor::with(['user', 'clinic'])
                       ->whereHas('availabilities', function ($q) {
                           $q->where('available_date', '>=', now()->toDateString());
                       });

        // Search by doctor name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        // Filter by specialty
        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        $doctors = $query->paginate(12);

        // Get unique specialties for filter dropdown
        $specialties = Doctor::distinct()->pluck('specialty');

        return view('patient.doctors.index', compact('doctors', 'specialties'));
    }

    /**
     * Show doctor profile with available time slots
     */
    public function show(Doctor $doctor)
    {
        $doctor->load([
            'user', 
            'clinic', 
            'availabilities' => function ($query) {
                $query->where('available_date', '>=', now()->toDateString())
                      ->orderBy('available_date')
                      ->orderBy('start_time');
            }
        ]);

        return view('patient.doctors.show', compact('doctor'));
    }
}