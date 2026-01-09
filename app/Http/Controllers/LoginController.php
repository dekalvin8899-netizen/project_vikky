<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    //
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validasi = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3'
        ]);

        if (Auth::attempt($validasi))
        {
            return view('Dashboard');
        }

        return back()->withErrors(['login_error' => 'email dan password tidak cocok']);

    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('auth.login');
    }

}