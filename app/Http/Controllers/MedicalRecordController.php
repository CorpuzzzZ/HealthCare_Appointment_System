<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    // ✅ We removed the constructor middleware to fix the error
    // Protection is handled in the routes instead (safer)

    /**
     * Display all medical records created by the logged-in doctor
     */
    public function index()
    {
        $records = MedicalRecord::where('doctor_id', Auth::user()->doctor->id)
                    ->with(['patient.user', 'appointment'])
                    ->latest()
                    ->get();

        return view('doctor.medical-records.index', compact('records'));
    }

    /**
     * Show form to add medical record for a specific appointment
     */
    public function create(Appointment $appointment)
    {
        // Security: Only the assigned doctor can create record
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403, 'You are not authorized to add records for this appointment.');
        }

        // Prevent duplicate record for the same appointment
        $existing = MedicalRecord::where('appointment_id', $appointment->id)->first();

        if ($existing) {
            return redirect()->route('doctor.medical-records.index')
                             ->with('info', 'Medical record already exists for this appointment.');
        }

        return view('doctor.medical-records.create', compact('appointment'));
    }

    /**
     * Store new medical record
     */
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis'      => 'required|string|min:5',
            'treatment'      => 'required|string|min:5',
            'notes'          => 'nullable|string',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        // Security check
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        MedicalRecord::create([
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => Auth::user()->doctor->id,
            'appointment_id' => $request->appointment_id,
            'diagnosis'      => $request->diagnosis,
            'treatment'      => $request->treatment,
            'notes'          => $request->notes,
        ]);

        // Mark appointment as Completed
        $appointment->update(['status' => 'Completed']);

        return redirect()->route('doctor.appointments.index')
                         ->with('success', 'Medical record saved successfully!');
    }
}