<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Availability;
use App\Models\MedicalRecord;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Patient Dashboard - Using View
     */
    public function patientDashboard()
    {
        $user = Auth::user();
        $patient = $user->patient;

        if (!$patient) {
            abort(404, 'Patient profile not found. Please complete your profile.');
        }

        // Using the View - Much cleaner!
        $upcomingAppointments = DB::table('patient_appointment_history')
            ->where('patient_user_id', $user->id)
            ->where('appointment_date', '>=', Carbon::today())
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $appointmentHistory = DB::table('patient_appointment_history')
            ->where('patient_user_id', $user->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->limit(8)
            ->get();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('patient.dashboard', compact(
            'upcomingAppointments',
            'appointmentHistory',
            'notifications',
            'patient'
        ));
    }

    /**
     * Doctor Dashboard - Using View
     */
    public function doctorDashboard()
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        if (!$doctor) {
            abort(404, 'Doctor profile not found. Please complete your profile.');
        }

        // Using the View for appointments
        $todaysAppointments = DB::table('doctor_todays_appointments')
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', Carbon::today())
            ->get();

        $upcomingAppointments = DB::table('doctor_todays_appointments')
            ->where('doctor_id', $doctor->id)
            ->where('appointment_date', '>', Carbon::today())
            ->limit(6)
            ->get();

        $recentMedicalRecords = MedicalRecord::where('doctor_id', $doctor->id)
            ->latest()
            ->with('patient.user')
            ->limit(5)
            ->get();

        $availabilities = Availability::where('doctor_id', $doctor->id)
            ->where('available_date', '>=', Carbon::today())
            ->where('available_date', '<=', Carbon::today()->addDays(7))
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->limit(8)
            ->get();

        return view('doctor.dashboard', compact(
            'todaysAppointments',
            'upcomingAppointments',
            'recentMedicalRecords',
            'availabilities',
            'notifications',
            'doctor'
        ));
    }
}