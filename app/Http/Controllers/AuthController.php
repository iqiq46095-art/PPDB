<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // pastikan file ini ADA
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;
        
        // Cek kredensial berdasarkan email
        if ($email == 'admin@gmail.com' && $password == 'admin123') {
            $request->session()->put('user_role', 'admin');
            $request->session()->save();
            return redirect('/dashboard');
        } 
        elseif ($email == 'panitia@gmail.com' && $password == 'panitia123') {
            $request->session()->put('user_role', 'panitia');
            $request->session()->save();
            return redirect('/dashboard-panitia');
        }
        elseif ($email == 'kepsek@gmail.com' && $password == 'kepsek123') {
            $request->session()->put('user_role', 'kepsek');
            $request->session()->save();
            return redirect()->route('dashboard.kepsek');
        }
        elseif ($email == 'keuangan@gmail.com' && $password == 'keuangan123') {
            $request->session()->put('user_role', 'keuangan');
            $request->session()->save();
            return redirect('/dashboard-keuangan');
        }
        else {
            return back()->withErrors(['email' => 'Email atau password salah']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}