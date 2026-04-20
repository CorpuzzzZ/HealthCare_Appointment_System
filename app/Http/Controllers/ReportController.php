<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'monthly');

        // Use the Monthly Stats View (Very powerful)
        $monthlyStats = DB::table('monthly_appointment_stats')
            ->orderBy('month_year', 'desc')
            ->get();

        // Get appointments using View based on role
        if ($user->role === 'doctor') {
            $appointments = DB::table('doctor_todays_appointments')
                ->where('doctor_id', $user->doctor->id)
                ->where('appointment_date', '>=', $this->getStartDate($period))
                ->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time')
                ->get();

            $isDoctor = true;
        } else {
            $appointments = DB::table('patient_appointment_history')
                ->where('patient_user_id', $user->id)
                ->where('appointment_date', '>=', $this->getStartDate($period))
                ->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time', 'desc')
                ->get();

            $isDoctor = false;
        }

        // Calculate statistics from the data
        $totalAppointments = $appointments->count();
        $completed = $appointments->where('status', 'completed')->count();
        $cancelled = $appointments->where('status', 'cancelled')->count();
        $pending   = $appointments->whereIn('status', ['booked', 'rescheduled'])->count();

        $doctorStats = null;
        if ($isDoctor) {
            $doctorStats = [
                'total_patients'     => $appointments->pluck('patient_name')->unique()->count(),
                'most_common_status' => $appointments->groupBy('status')
                                                    ->sortByDesc(fn($group) => $group->count())
                                                    ->keys()
                                                    ->first() ?? 'N/A',
            ];
        }

        return view('reports.index', compact(
            'appointments', 
            'totalAppointments', 
            'completed', 
            'cancelled', 
            'pending',
            'period',
            'isDoctor',
            'doctorStats',
            'monthlyStats'           // ← New: passing monthly stats
        ));
    }

    private function getStartDate($period)
    {
        return match ($period) {
            'daily'   => Carbon::today()->toDateString(),
            'weekly'  => Carbon::now()->subDays(7)->toDateString(),
            'monthly' => Carbon::now()->subDays(30)->toDateString(),
            default   => Carbon::now()->subDays(30)->toDateString(),
        };
    }
}