<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Availability;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // ====================== PATIENT SIDE ======================

    /**
     * Display patient's appointments
     */
    public function index()
    {
        $appointments = Appointment::where('patient_id', auth()->user()->patient->id)
            ->with(['doctor.user'])                    // Load doctor info
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time')
            ->get();

        return view('patient.appointments.index', compact('appointments'));
    }

    /**
     * Show booking form
     */
    public function create()
    {
        $doctors = Doctor::with('user')->get();
        return view('patient.appointments.create', compact('doctors'));
    }

    /**
     * Book a new appointment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
        ]);

        $doctorId = $validated['doctor_id'];
        $date     = $validated['appointment_date'];
        $time     = $validated['appointment_time'];

        // 1. Check doctor availability
        $isAvailable = Availability::where('doctor_id', $doctorId)
            ->where('available_date', $date)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>', $time)
            ->exists();

        if (!$isAvailable) {
            return back()->withInput()
                         ->with('error', 'The doctor is not available at the selected date and time.');
        }

        // 2. Check for double booking
        if (Appointment::isSlotBooked($doctorId, $date, $time)) {
            return back()->withInput()
                         ->with('error', 'This time slot is already booked by another patient.');
        }

        // 3. Create the appointment
        Appointment::create([
            'patient_id'       => auth()->user()->patient->id,
            'doctor_id'        => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'status'           => 'booked',
        ]);

        return redirect()->route('patient.appointments.index')
                         ->with('success', 'Appointment booked successfully!');
    }

    /**
     * Show reschedule form
     */
    public function edit(Appointment $appointment)
    {
        if ($appointment->patient_id !== auth()->user()->patient->id) {
            abort(403, 'Unauthorized action.');
        }

        $doctors = Doctor::with('user')->get();
        return view('patient.appointments.edit', compact('appointment', 'doctors'));
    }

    /**
     * Reschedule appointment
     */
    public function update(Request $request, Appointment $appointment)
    {
        if ($appointment->patient_id !== auth()->user()->patient->id) {
            abort(403);
        }

        $validated = $request->validate([
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
        ]);

        $doctorId = $validated['doctor_id'];
        $date     = $validated['appointment_date'];
        $time     = $validated['appointment_time'];

        // Only validate availability if anything changed
        if ($appointment->doctor_id != $doctorId || 
            $appointment->appointment_date != $date || 
            $appointment->appointment_time != $time) {

            $isAvailable = Availability::where('doctor_id', $doctorId)
                ->where('available_date', $date)
                ->where('start_time', '<=', $time)
                ->where('end_time', '>', $time)
                ->exists();

            if (!$isAvailable) {
                return back()->withInput()->with('error', 'Doctor is not available at the new time.');
            }

            if (Appointment::isSlotBooked($doctorId, $date, $time) && 
                !($appointment->doctor_id == $doctorId && 
                  $appointment->appointment_date == $date && 
                  $appointment->appointment_time == $time)) {
                
                return back()->withInput()->with('error', 'This new time slot is already taken.');
            }
        }

        $appointment->update([
            'doctor_id'        => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'status'           => 'rescheduled',
        ]);

        return redirect()->route('patient.appointments.index')
                         ->with('success', 'Appointment rescheduled successfully!');
    }

    /**
     * Cancel appointment
     */
    public function destroy(Appointment $appointment)
    {
        if ($appointment->patient_id !== auth()->user()->patient->id) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('patient.appointments.index')
                         ->with('success', 'Appointment cancelled successfully.');
    }

    // ====================== DOCTOR SIDE ======================

    /**
     * Doctor's appointment list
     */
    public function doctorIndex()
    {
        $appointments = Appointment::where('doctor_id', auth()->user()->doctor->id)
            ->with('patient.user')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return view('doctor.appointments.index', compact('appointments'));
    }
}