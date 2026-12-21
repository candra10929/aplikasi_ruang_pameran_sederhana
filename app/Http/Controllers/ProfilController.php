<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Komentar;
use App\Models\Karya;
use App\Models\LikeKarya;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Halaman Profil: lihat profil dan edit nama, foto, jurusan, program studi. */
class ProfilController extends Controller
{
    private const FOLDER_FOTO = 'uploads/profil';

    /** GET /profil */
    public function saya(Request $request): RedirectResponse
    {
        return redirect()->route('profil.lihat', $request->user()->id_akun);
    }

    /** GET /profil/{akun} */
    public function lihat(Request $request, Akun $akun): View
    {
        abort_unless($akun->isMahasiswa(), 403, 'Hanya profil mahasiswa yang bisa dilihat.');

        $uid = $request->user()->id_akun;

        $uid = $request->user()->id_akun;

        $karya = $akun->karya()
            ->denganInfo($uid)
            ->orderByDesc('is_pinned')
            ->latest('id_karya')
            ->get();

        $kolaborasi = $akun->karyaKolaborasi()
            ->denganInfo($uid)
            ->latest('karya.id_karya')
            ->get();

        $idKarya = $akun->karya()->select('id_karya');

        $statistik = [
            'karya' => $karya->count(),
            'like' => LikeKarya::whereIn('id_karya', $idKarya)->count(),
            'komentar' => Komentar::whereIn('id_karya', $idKarya)->count(),
            'kolaborasi' => $kolaborasi->count(),
        ];

        return view('profil.show', [
            'akun' => $akun,
            'karya' => $karya,
            'kolaborasi' => $kolaborasi,
            'statistik' => $statistik,
            'milikSendiri' => (int) $uid === (int) $akun->id_akun,
        ]);
    }

    /** GET /profil/edit */
    public function edit(Request $request): View
    {
        return view('profil.edit', ['akun' => $request->user()]);
    }

    /** PUT /profil */
    public function update(Request $request): RedirectResponse
    {
        $akun = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'jurusan.max' => 'Jurusan maksimal 100 karakter.',
            'program_studi.max' => 'Program studi maksimal 100 karakter.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $akun->name = trim($data['name']);
        $akun->jurusan = $this->bersihkan($data['jurusan'] ?? null);
        $akun->program_studi = $this->bersihkan($data['program_studi'] ?? null);

        if ($request->hasFile('foto_profil')) {
            $this->hapusFotoLama($akun);
            $akun->foto_profil = $this->simpanFoto($request->file('foto_profil'));
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFotoLama($akun);
            $akun->foto_profil = null;
        }

        $akun->save();

        LogAktivitas::catat($akun, 'Edit Profil', 'Memperbarui data profil');

        return redirect()->route('profil.lihat', $akun->id_akun)
            ->with('sukses', 'Profil berhasil diperbarui.');
    }

    /** POST /karya/{karya}/pin */
    public function pin(Request $request, Karya $karya): RedirectResponse
    {
        abort_unless((int) $karya->id_akun === (int) $request->user()->id_akun, 403);

        $karya->is_pinned = !$karya->is_pinned;
        $karya->save();

        return back()->with('sukses', $karya->is_pinned ? 'Karya di-pin.' : 'Pin karya dilepas.');
    }

    private function bersihkan(?string $teks): ?string
    {
        $teks = trim((string) $teks);

        return $teks === '' ? null : $teks;
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $nama = Str::uuid() . '.' . $file->extension();
        $file->move(public_path(self::FOLDER_FOTO), $nama);

        return self::FOLDER_FOTO . '/' . $nama;
    }

    private function hapusFotoLama(Akun $akun): void
    {
        $lama = (string) $akun->foto_profil;

        // Hanya hapus file di folder profil, jangan gambar karya
        if (str_starts_with($lama, self::FOLDER_FOTO . '/') && is_file(public_path($lama))) {
            @unlink(public_path($lama));
        }
    }
}