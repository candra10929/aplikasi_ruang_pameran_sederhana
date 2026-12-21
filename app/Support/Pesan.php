<?php

namespace App\Support;

/** Pesan error bahasa Indonesia, dipakai semua controller. */
class Pesan
{
    public static function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'unique' => ':attribute sudah dipakai.',
            'confirmed' => 'Konfirmasi :attribute tidak sama.',
            'exists' => ':attribute tidak valid.',
            'in' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus :values.',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip (-) dan garis bawah (_).',
            'required_with' => ':attribute wajib diisi untuk mengganti kata sandi.',
            'current_password' => 'Kata sandi saat ini salah.',
            'different' => 'Kata sandi baru harus berbeda dari kata sandi lama.',
            'uploaded' => 'Unggahan :attribute gagal (ukuran file melebihi batas server).',
        ];
    }

    public static function atribut(): array
    {
        return [
            'name' => 'Nama',
            'username' => 'Username',
            'password' => 'Password',
            'password_lama' => 'Kata sandi saat ini',
            'password_baru' => 'Kata sandi baru',
            'bio' => 'Deskripsi',
            'foto' => 'Foto',
            'file' => 'File karya',
            'thumbnail' => 'Thumbnail',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'id_kategori' => 'Kategori',
            'tools' => 'Tools',
            'kolaborator' => 'Kolaborator',
            'isi_komentar' => 'Komentar',
            'level' => 'Role',
        ];
    }
}
