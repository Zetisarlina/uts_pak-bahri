<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // TAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        return view('login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $username = trim($request->username);
        $password = trim($request->password);

        if ($username === 'admin' && $password === '123') {
            session([
                'login' => true,
                'user' => 'admin'
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau password salah');
    }

    // LOGOUT
    public function logout()
    {
        session()->forget('login');
        return redirect('/login');
    }
}