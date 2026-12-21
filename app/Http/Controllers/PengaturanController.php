<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Support\Pesan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Halaman Pengaturan Akun: ubah nama, username, deskripsi (kolom bio), dan password (opsional). */
class PengaturanController extends Controller
{
    /** GET /pengaturan */
    public function edit(Request $request): View
    {
        return view('pengaturan.edit', ['akun' => $request->user()]);
    }

    /** PUT /pengaturan */
    public function update(Request $request): RedirectResponse
    {
        $akun = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => [
                'required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii',
                Rule::unique('akun', 'username')->ignore($akun->id_akun, 'id_akun'),
            ],
            'bio' => ['nullable', 'string', 'max:200'],
            // Kata sandi saat ini hanya diminta kalau pengguna mengisi kata sandi baru
            'password_lama' => ['nullable', 'required_with:password_baru', 'current_password'],
            // Kata sandi baru boleh dikosongkan kalau hanya mau ganti nama/username/deskripsi
            'password_baru' => ['nullable', 'string', 'min:8', 'max:20', 'different:password_lama', 'confirmed'],
        ], Pesan::pesan(), Pesan::atribut());

        $akun->name = $data['name'];
        $akun->username = $data['username'];
        $akun->bio = $data['bio'] ?? null;

        // Model Akun sudah punya cast 'hashed', jadi cukup isi password mentah
        if (! empty($data['password_baru'])) {
            $akun->password = $data['password_baru'];
        }

        $akun->save();

        LogAktivitas::catat($akun, 'Edit Akun', 'Memperbarui pengaturan akun');

        return redirect()->route('pengaturan')->with('sukses', 'Pengaturan akun berhasil disimpan.');
    }
}