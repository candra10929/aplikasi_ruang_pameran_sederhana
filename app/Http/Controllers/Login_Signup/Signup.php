<?php

namespace App\Http\Controllers\Login_Signup;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class Signup extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'usn' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', 'unique:akun,username'],
            'pw'  => ['required', 'string', 'min:8', 'max:20'],
            'kpw' => ['required', 'same:pw'],
        ], [
            'usn.required'   => 'Username wajib diisi!',
            'usn.min'        => 'Username minimal 3 karakter!',
            'usn.max'        => 'Username maksimal 30 karakter!',
            'usn.alpha_dash' => 'Username hanya boleh menggunakan huruf, angka, strip, dan underscore!',
            'usn.unique'     => 'Username telah digunakan!',

            'pw.required'    => 'Password wajib diisi!',
            'pw.min'         => 'Password minimal 8 karakter!',
            'pw.max'         => 'Password maksimal 20 karakter!',

            'kpw.required'   => 'Konfirmasi password wajib diisi!',
            'kpw.same'       => 'Password anda tidak cocok!',
        ]);

        // Menyimpan akun ke database
        $akun = Akun::create([
            'name'     => $data['usn'],
            'username' => $data['usn'],
            'password' => $data['pw'],
            'level'    => 'user',
        ]);

        LogAktivitas::catat($akun, 'Daftar', 'Membuat akun baru');

        // Mengarahkan pengguna ke halaman login
        return redirect('/login')
            ->with('pesan_sukses', 'Akun berhasil dibuat!');
    }
}
    