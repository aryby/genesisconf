<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Filament\Facades\Filament;
use App\Mail\AccountValidation;
use Illuminate\Support\Facades\Mail;

class AuthorRegistrationController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'ver'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign author role
        $user->assignRole('author');
// Send verification email
Mail::to($user->email)->send(
    new AccountValidation($user)
);
        // Automatically login
        Auth::login($user);

        // Regenerate session for security
        $request->session()->regenerate();

        // Redirect to Author Filament Panel
        return redirect()->to(
            Filament::getPanel('author')->getUrl()
        );
    }
}