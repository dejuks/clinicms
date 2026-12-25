<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function loginPost(Request $request)
    {
        // Validate
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        // "Remember me" keeps staff logged in (also used by the Android app)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            // play the notification sound once on the first page after login (if unread notifications)
            $request->session()->put('notif_login_sound', true);

            $user = auth()->user();

            // Load role relationship
            $role = $user->role->name ?? null;

            // Redirect based on role
            switch ($role) {

                case 'admin':
                    return redirect('/admin/dashboard');

                case 'cashier':
                    return redirect('/cashier/dashboard');

                case 'nurse':
                    return redirect('/nurse/dashboard');

                case 'doctor':
                    return redirect('/doctor/dashboard');

                case 'laboratory':
                    return redirect('/lab/dashboard');

                case 'pharmacy':
                    return redirect('/pharmacy/dashboard');

                default:
                    return redirect('/dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Invalid username or password',
        ])->withInput();
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
