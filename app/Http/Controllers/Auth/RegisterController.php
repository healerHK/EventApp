<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validate the incoming request data

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'agree_policy' => 'accepted',
        ],  [
            'username.unique' => 'This username is already taken. Please choose another one.',
            'email.unique' => 'This email has already been registered. Please use another email.',
            'password.confirmed' => 'The password confirmation does not match.',
            'agree_policy.accepted' => 'You must agree to the privacy policy and terms of use.',
        ]);

        // Create the user with 'attendee' role by default
        
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'attendee'
        ]);

        Auth::login($user);

        return redirect('/');
    }
}
