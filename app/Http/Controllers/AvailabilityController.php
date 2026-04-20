<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    // Removed constructor middleware to avoid the error
    // We will handle protection using Route middleware only (safer & cleaner)

    /**
     * Display all availability slots for the logged-in doctor
     */
    public function index()
    {
        $availabilities = Availability::where('doctor_id', Auth::user()->doctor->id)
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        return view('doctor.availabilities.index', compact('availabilities'));
    }

    /**
     * Show the form for creating a new availability slot
     */
    public function create()
    {
        return view('doctor.availabilities.create');
    }

    /**
     * Store a newly created availability slot
     */
    public function store(Request $request)
    {
        $request->validate([
            'available_date' => 'required|date|after_or_equal:today',
            'start_time'     => 'required',
            'end_time'       => 'required|after:start_time',
        ]);

        $doctorId = Auth::user()->doctor->id;

        // Overlap prevention
        $overlap = Availability::where('doctor_id', $doctorId)
            ->where('available_date', $request->available_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($overlap) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'This time slot overlaps with an existing availability!');
        }

        Availability::create([
            'doctor_id'      => $doctorId,
            'available_date' => $request->available_date,
            'start_time'     => $request->start_time,
            'end_time'       => $request->end_time,
        ]);

        return redirect()->route('doctor.availabilities.index')
                         ->with('success', 'Availability created successfully!');
    }

    public function edit(Availability $availability)
    {
        if ($availability->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        return view('doctor.availabilities.edit', compact('availability'));
    }

    public function update(Request $request, Availability $availability)
    {
        if ($availability->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $request->validate([
            'available_date' => 'required|date|after_or_equal:today',
            'start_time'     => 'required',
            'end_time'       => 'required|after:start_time',
        ]);

        $availability->update($request->only(['available_date', 'start_time', 'end_time']));

        return redirect()->route('doctor.availabilities.index')
                         ->with('success', 'Availability updated successfully!');
    }

    public function destroy(Availability $availability)
    {
        if ($availability->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $availability->delete();

        return redirect()->route('doctor.availabilities.index')
                         ->with('success', 'Availability deleted successfully!');
    }
}