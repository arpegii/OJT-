<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Get the correct dashboard route based on user role
     */
    private function getDashboardRoute($user)
    {
        if (!$user) return 'home'; // fallback

        return $user->role === 'admin' ? 'admin.dashboard' : 'staff.dashboard';
    }

    // Show the home page (starting screen)
    public function showHome()
    {
        $user = Auth::user();
        if ($user) {
            return redirect()->route($this->getDashboardRoute($user));
        }

        return view('auth.home');
    }

    // Show the register page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,staff',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('home')->with('success', 'Account created! Please login.');
    }

    // Show the login page
    public function showLogin()
    {
        $user = Auth::user();
        if ($user) {
            return redirect()->route($this->getDashboardRoute($user));
        }

        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            return redirect()->route($this->getDashboardRoute(Auth::user()));
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
