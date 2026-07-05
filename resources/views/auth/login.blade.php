@extends('layouts.master')

@section('content')

{{-- Login Form for Existing Users --}}

<div class="auth-container login">
    <div class="auth-card">
        <h2>Login</h2>
        {{-- Show Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="extra-links">
            <a href="{{ route('register') }}">Don’t have an account? Register</a>
        </div>
    </div>
</div>
@endsection
