@extends('layouts.guest')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ __('Create Account') }}</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- First Name -->
                        <div class="row mb-3">
                            <label for="first_name" class="col-md-4 col-form-label text-md-end">First Name</label>
                            <div class="col-md-6">
                                <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                       name="first_name" value="{{ old('first_name') }}" required autofocus>
                                @error('first_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div class="row mb-3">
                            <label for="middle_name" class="col-md-4 col-form-label text-md-end">Middle Name (Optional)</label>
                            <div class="col-md-6">
                                <input id="middle_name" type="text" class="form-control @error('middle_name') is-invalid @enderror" 
                                       name="middle_name" value="{{ old('middle_name') }}">
                                @error('middle_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="row mb-3">
                            <label for="last_name" class="col-md-4 col-form-label text-md-end">Last Name</label>
                            <div class="col-md-6">
                                <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                       name="last_name" value="{{ old('last_name') }}" required>
                                @error('last_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Email Address</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Role Selection -->
                        <div class="row mb-3">
                            <label for="role" class="col-md-4 col-form-label text-md-end">Register As</label>
                            <div class="col-md-6">
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" 
                                        required onchange="toggleFields()">
                                    <option value="">Select Role</option>
                                    <option value="patient" {{ old('role') == 'patient' ? 'selected' : '' }}>Patient</option>
                                    <option value="doctor" {{ old('role') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Patient Fields -->
                        <div id="patientFields" style="display: none;">
                            <div class="row mb-3">
                                <label for="age" class="col-md-4 col-form-label text-md-end">Age</label>
                                <div class="col-md-6">
                                    <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" 
                                           value="{{ old('age') }}" min="1" max="120">
                                    @error('age')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="gender" class="col-md-4 col-form-label text-md-end">Gender</label>
                                <div class="col-md-6">
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="contact_number" class="col-md-4 col-form-label text-md-end">Contact Number</label>
                                <div class="col-md-6">
                                    <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" 
                                           value="{{ old('contact_number') }}">
                                    @error('contact_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="address" class="col-md-4 col-form-label text-md-end">Address</label>
                                <div class="col-md-6">
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                              rows="2">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ==================== DOCTOR FIELDS ==================== -->
                        <div id="doctorFields" style="display: none;">
                            <div class="row mb-3">
                                <label for="specialty" class="col-md-4 col-form-label text-md-end">Specialty</label>
                                <div class="col-md-6">
                                    <select name="specialty" class="form-select @error('specialty') is-invalid @enderror">
                                        <option value="">Select Specialty</option>
                                        <option value="General Practitioner">General Practitioner</option>
                                        <option value="Cardiologist">Cardiologist</option>
                                        <option value="Pediatrician">Pediatrician</option>
                                        <option value="Dermatologist">Dermatologist</option>
                                        <option value="Gynecologist">Gynecologist</option>
                                        <option value="Neurologist">Neurologist</option>
                                        <option value="Orthopedist">Orthopedist</option>
                                        <option value="Surgeon">Surgeon</option>
                                    </select>
                                    @error('specialty')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="contact_number" class="col-md-4 col-form-label text-md-end">Contact Number</label>
                                <div class="col-md-6">
                                    <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" 
                                           value="{{ old('contact_number') }}">
                                    @error('contact_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Doctor's Personal Address -->
                            <div class="row mb-3">
                                <label for="doctor_address" class="col-md-4 col-form-label text-md-end">Doctor's Personal Address</label>
                                <div class="col-md-6">
                                    <textarea name="doctor_address" class="form-control @error('doctor_address') is-invalid @enderror" 
                                              rows="2">{{ old('doctor_address') }}</textarea>
                                    @error('doctor_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Clinic Information -->
                            <div class="row mb-3">
                                <label for="clinic_name" class="col-md-4 col-form-label text-md-end">Clinic Name <span class="text-danger">*</span></label>
                                <div class="col-md-6">
                                    <input type="text" name="clinic_name" class="form-control @error('clinic_name') is-invalid @enderror" 
                                           value="{{ old('clinic_name') }}">
                                    @error('clinic_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="clinic_address" class="col-md-4 col-form-label text-md-end">Clinic Address <span class="text-danger">*</span></label>
                                <div class="col-md-6">
                                    <textarea name="clinic_address" class="form-control @error('clinic_address') is-invalid @enderror" 
                                              rows="3">{{ old('clinic_address') }}</textarea>
                                    @error('clinic_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="clinic_contact" class="col-md-4 col-form-label text-md-end">Clinic Contact Number</label>
                                <div class="col-md-6">
                                    <input type="text" name="clinic_contact" class="form-control @error('clinic_contact') is-invalid @enderror" 
                                           value="{{ old('clinic_contact') }}">
                                    @error('clinic_contact')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">Password</label>
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="row mb-3">
                            <label for="password_confirmation" class="col-md-4 col-form-label text-md-end">Confirm Password</label>
                            <div class="col-md-6">
                                <input id="password_confirmation" type="password" class="form-control" 
                                       name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <a class="btn btn-link" href="{{ route('login') }}">Already have an account?</a>
                                <button type="submit" class="btn btn-primary">Register</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const role = document.getElementById('role').value;
    const patientFields = document.getElementById('patientFields');
    const doctorFields = document.getElementById('doctorFields');

    if (role === 'patient') {
        patientFields.style.display = 'block';
        doctorFields.style.display = 'none';
    } else if (role === 'doctor') {
        patientFields.style.display = 'none';
        doctorFields.style.display = 'block';
    } else {
        patientFields.style.display = 'none';
        doctorFields.style.display = 'none';
    }
}

// Run on page load
window.onload = toggleFields;
</script>
@endsection
{{-- @extends('layouts.guest')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ __('Create Account') }}</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- First Name -->
                        <div class="row mb-3">
                            <label for="first_name" class="col-md-4 col-form-label text-md-end">First Name</label>
                            <div class="col-md-6">
                                <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                       name="first_name" value="{{ old('first_name') }}" required autofocus>
                                @error('first_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div class="row mb-3">
                            <label for="middle_name" class="col-md-4 col-form-label text-md-end">Middle Name (Optional)</label>
                            <div class="col-md-6">
                                <input id="middle_name" type="text" class="form-control @error('middle_name') is-invalid @enderror" 
                                       name="middle_name" value="{{ old('middle_name') }}">
                                @error('middle_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="row mb-3">
                            <label for="last_name" class="col-md-4 col-form-label text-md-end">Last Name</label>
                            <div class="col-md-6">
                                <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                       name="last_name" value="{{ old('last_name') }}" required>
                                @error('last_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Email Address</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Role Selection -->
                        <div class="row mb-3">
                            <label for="role" class="col-md-4 col-form-label text-md-end">Register As</label>
                            <div class="col-md-6">
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" 
                                        required onchange="toggleFields()">
                                    <option value="">Select Role</option>
                                    <option value="patient" {{ old('role') == 'patient' ? 'selected' : '' }}>Patient</option>
                                    <option value="doctor" {{ old('role') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Patient Fields -->
                        <div id="patientFields" style="display: none;">
                            <div class="row mb-3">
                                <label for="age" class="col-md-4 col-form-label text-md-end">Age</label>
                                <div class="col-md-6">
                                    <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" 
                                           value="{{ old('age') }}" min="1" max="120">
                                    @error('age')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="gender" class="col-md-4 col-form-label text-md-end">Gender</label>
                                <div class="col-md-6">
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="contact_number" class="col-md-4 col-form-label text-md-end">Contact Number</label>
                                <div class="col-md-6">
                                    <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" 
                                           value="{{ old('contact_number') }}">
                                    @error('contact_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="address" class="col-md-4 col-form-label text-md-end">Address</label>
                                <div class="col-md-6">
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                              rows="2">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Doctor Fields -->
                        <div id="doctorFields" style="display: none;">
                            <div class="row mb-3">
                                <label for="specialty" class="col-md-4 col-form-label text-md-end">Specialty</label>
                                <div class="col-md-6">
                                    <select name="specialty" class="form-select @error('specialty') is-invalid @enderror">
                                        <option value="">Select Specialty</option>
                                        <option value="General Practitioner">General Practitioner</option>
                                        <option value="Cardiologist">Cardiologist</option>
                                        <option value="Pediatrician">Pediatrician</option>
                                        <option value="Dermatologist">Dermatologist</option>
                                        <option value="Gynecologist">Gynecologist</option>
                                        <option value="Neurologist">Neurologist</option>
                                        <option value="Orthopedist">Orthopedist</option>
                                        <option value="Surgeon">Surgeon</option>
                                    </select>
                                    @error('specialty')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="contact_number" class="col-md-4 col-form-label text-md-end">Contact Number</label>
                                <div class="col-md-6">
                                    <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" 
                                           value="{{ old('contact_number') }}">
                                    @error('contact_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="address" class="col-md-4 col-form-label text-md-end">Address</label>
                                <div class="col-md-6">
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                              rows="2">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">Password</label>
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="row mb-3">
                            <label for="password_confirmation" class="col-md-4 col-form-label text-md-end">Confirm Password</label>
                            <div class="col-md-6">
                                <input id="password_confirmation" type="password" class="form-control" 
                                       name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <a class="btn btn-link" href="{{ route('login') }}">Already have an account?</a>
                                <button type="submit" class="btn btn-primary">Register</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const role = document.getElementById('role').value;
    const patientFields = document.getElementById('patientFields');
    const doctorFields = document.getElementById('doctorFields');

    if (role === 'patient') {
        patientFields.style.display = 'block';
        doctorFields.style.display = 'none';
    } else if (role === 'doctor') {
        patientFields.style.display = 'none';
        doctorFields.style.display = 'block';
    } else {
        patientFields.style.display = 'none';
        doctorFields.style.display = 'none';
    }
}

// Run on page load
window.onload = toggleFields;
</script>
@endsection --}}