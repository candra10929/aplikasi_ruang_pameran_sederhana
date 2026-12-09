<?php

namespace App\Http\Controllers\Login_Signup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Login extends Controller
{
    public function login(Request $request)
    {
        $credentials = [
            'username' => $request->usn,
            'password' => $request->pw
        ];

        // Mengambil status Ingat saya dari form
        $remember = $request->has('add');

        if (Auth::attempt($credentials, $remember)) {

            // Memperbarui Session ID
            $request->session()->regenerate();

            // Menyimpan informasi tambahan ke Session
            $request->session()->put('waktu_login', now());

            return redirect('/signup');

        } else {
            return back()
                ->withInput($request->only('usn'))
                ->with('pesan_salah', 'Username atau password salah!');
        }
    }
}
