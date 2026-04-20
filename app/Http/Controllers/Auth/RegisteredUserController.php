<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use App\Models\User;
// use App\Models\Patient;
// use App\Models\Doctor;
// use App\Models\Clinic;
// use Illuminate\Auth\Events\Registered;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rules;

// class RegisteredUserController extends Controller
// {
//     /**
//      * Display the registration view.
//      */
//     public function create()
//     {
//         return view('auth.register');
//     }

//     /**
//  * Handle an incoming registration request.
//  */
// public function store(Request $request): RedirectResponse
// {
//     $request->validate([
//         'first_name' => 'required|string|max:255',
//         'last_name'  => 'required|string|max:255',
//         'email'      => 'required|email|unique:users',
//         'password'   => 'required|confirmed',
//         'role'       => 'required|in:patient,doctor',
//     ]);

//     $user = User::create([
//         'first_name' => $request->first_name,
//         'last_name'  => $request->last_name,
//         'email'      => $request->email,
//         'password'   => Hash::make($request->password),
//         'role'       => $request->role,
//     ]);

//     if ($request->role === 'patient') {
//         Patient::create([
//             'user_id'        => $user->id,
//             'age'            => $request->age ?? 25,
//             'gender'         => $request->gender ?? 'Male',
//             'contact_number' => $request->contact_number ?? '09123456789',
//             'address'        => $request->address ?? 'Default Address',
//         ]);
//     } else {
//         $clinic = Clinic::firstOrCreate(['clinic_name' => 'Default Clinic']);

//         Doctor::create([
//             'user_id'   => $user->id,
//             'specialty' => $request->specialty ?? 'General Practitioner',
//             'clinic_id' => $clinic->id,
//             'contact_number' => $request->contact_number ?? '',
//             'address'   => $request->address ?? '',
//         ]);
//     }

//     event(new Registered($user));
//     Auth::login($user);

//     return redirect()->route('dashboard');
// }
// }
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Clinic;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|confirmed',
            'role'           => 'required|in:patient,doctor',

            // Patient fields
            'age'            => 'nullable|integer|min:1|max:120',
            'gender'         => 'nullable|in:Male,Female,Other',
            'contact_number' => 'nullable|string|max:20',

            // Doctor fields
            'specialty'      => 'required_if:role,doctor|string|max:100',
            'clinic_name'    => 'required_if:role,doctor|string|max:255',
            'clinic_address' => 'required_if:role,doctor|string|max:500',
            'clinic_contact' => 'nullable|string|max:20',
            'doctor_address' => 'nullable|string|max:500',   // ← Added for doctor's personal address
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
        ]);

        if ($request->role === 'patient') {
            Patient::create([
                'user_id'        => $user->id,
                'age'            => $request->age ?? 25,
                'gender'         => $request->gender ?? 'Male',
                'contact_number' => $request->contact_number ?? '09123456789',
                'address'        => $request->address ?? 'Default Address',
            ]);
        } else {
            // Create Clinic with proper data
            $clinic = Clinic::create([
                'clinic_name'    => $request->clinic_name ?? 'Default Clinic',
                'address'        => $request->clinic_address ?? 'No address provided',
                'contact_number' => $request->clinic_contact ?? null,
            ]);

            Doctor::create([
                'user_id'        => $user->id,
                'specialty'      => $request->specialty ?? 'General Practitioner',
                'clinic_id'      => $clinic->id,
                'contact_number' => $request->contact_number ?? '',
                'address'        => $request->doctor_address ?? '',   // ← Doctor's personal address
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}