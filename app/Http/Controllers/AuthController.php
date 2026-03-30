<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.index');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // LOGIN SEDERHANA (biar langsung bisa)
        if ($email == 'admin@gmail.com' && $password == '123456') {

            session([
                'user' => 'Admin'
            ]);

            return redirect('/home');
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}