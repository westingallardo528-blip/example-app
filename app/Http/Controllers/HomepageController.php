<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class HomepageController extends Controller
{
    /**
     * Show the login page.
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('scan');
        }
        return view('homepage');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            if ($user->is_admin) {
                return redirect()->route('users.index')->with('success', 'Logged in successfully as Admin!');
            }
            
            return redirect()->route('scan')->with('success', 'Logged in successfully!');
        }

        return redirect()->route('homepage')->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('homepage');
    }
}
