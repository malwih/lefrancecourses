<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index', [
            'title' => 'Login',
            'active' => 'login'
        ]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Check if there's a redirect_to parameter in the URL
            if ($request->has('redirect_to')) {
                $redirectTo = $request->input('redirect_to');
                // Validate that the URL is from our app
                if (str_starts_with($redirectTo, url(''))) {
                    return redirect($redirectTo);
                }
            }
            
            return redirect()->intended('/dashboard');
        }

        return back()->with('loginError', 'Login failed! Please check your credentials and try again.');
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect('/');
    }
}
