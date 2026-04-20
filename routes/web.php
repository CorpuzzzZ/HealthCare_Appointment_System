<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Home - Redirect to login
Route::get('/', function () {
    return view('auth.login');
})->name('home');

// Breeze Authentication Routes
require __DIR__.'/auth.php';

// All Protected Routes
Route::middleware('auth')->group(function () {

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ====================== MAIN DASHBOARD - ROLE REDIRECT ======================
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (strtolower(trim($user->role ?? '')) === 'doctor') {
        return redirect('/doctor/dashboard');        // ← Direct URL instead of route name
    }

    return redirect('/patient/dashboard');           // ← Direct URL for patient too
})->name('dashboard');
    // ==================== PATIENT ROUTES ====================
    Route::middleware('role:patient')
        ->prefix('patient')
        ->name('patient.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'patientDashboard'])->name('dashboard');

            Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
            Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

            Route::resource('appointments', AppointmentController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        });

    // ==================== DOCTOR ROUTES ====================
    Route::middleware('role:doctor')
        ->prefix('doctor')
        ->name('doctor.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'doctorDashboard'])->name('dashboard');

            Route::resource('availabilities', AvailabilityController::class);

            Route::get('/appointments', [AppointmentController::class, 'doctorIndex'])->name('appointments.index');

            // Medical Records
            Route::get('/medical-records', [MedicalRecordController::class, 'index'])->name('medical-records.index');
        });

    // Shared Routes (Both Patient and Doctor)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});