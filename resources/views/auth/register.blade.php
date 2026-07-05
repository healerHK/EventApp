@extends('layouts.master')

@section('content')

{{-- Registration Form for New Users --}}

<div class="auth-container">
    <div class="auth-card">
        <h2>Register as Attendee</h2>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>

            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            @error('username')
                <div class="text-danger">{{ $message }}</div>
            @enderror
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>

            </div>

            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                @error('password_confirmation')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Privacy Policy and Terms of Use Agreement --}}
            <div class="policy-check">
                <input type="checkbox" name="agree_policy" id="agree_policy" value="1" required>
                <label for="agree_policy">
                    I agree to the 
                    <a href="{{ route('privacy.policy') }}" target="_blank">Privacy Policy</a> 
                    and 
                    <a href="/terms-of-use" target="_blank">Terms of Use</a>
                </label>
                @error('agree_policy')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>

        <div class="extra-links">
            <a href="{{ route('login') }}">Already have an account? Login</a>
        </div>
    </div>
</div>
@endsection

