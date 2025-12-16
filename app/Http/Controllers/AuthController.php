<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the unified login form for admins and customers.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login for either admins (email) or customers (username).
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'identifier' => 'required|string',
            'password'   => 'required|string',
        ]);

        $identifier = $validated['identifier'];
        $password   = $validated['password'];

        // Try admin login by email first
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            if (Auth::guard('admin')->attempt(['email' => $identifier, 'password' => $password])) {
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }
        }

        // Then try customer login by username
        if (Auth::guard('web')->attempt(['username' => $identifier, 'password' => $password])) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()
            ->withErrors(['identifier' => 'Invalid credentials.'])
            ->withInput($request->only('identifier'));
    }

    /**
     * Show the registration form for customers.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Create a new customer account.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name'            => 'required|string|max:255',
            'last_name'             => 'required|string|max:255',
            'username'              => 'required|string|max:50|unique:users,username',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'username'   => $validated['username'],
            'name'       => $validated['first_name'] . ' ' . $validated['last_name'],
            // Email remains required in the schema; generate an internal value.
            'email'      => $validated['username'] . '@customer.local',
            'password'   => $validated['password'],
        ]);

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    /**
     * Log out whichever guard is active.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
