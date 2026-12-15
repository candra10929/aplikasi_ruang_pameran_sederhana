<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\LogAktivitas;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Halaman admin: kelola akun (hanya level admin, diatur di routes/web.php). */
class AkunController extends Controller
{
    private const PER_HALAMAN = 6;

    /** GET /admin/akun?q=... */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $akuns = Akun::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('username', 'like', "%{$q}%")
                  ->orWhere('level', 'like', "%{$q}%");
            }))
            ->orderByDesc('id_akun')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.akun.index', compact('akuns', 'q'));
    }

    /** GET /admin/akun/create */
    public function create(): View
    {
        return view('admin.akun.create', ['akun' => new Akun()]);
    }

    /** POST /admin/akun */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), Pesan::pesan(), Pesan::atribut());

        // Nama dikosongkan = pakai username (sama seperti pendaftaran biasa)
        $data['name'] = filled($data['name'] ?? null) ? $data['name'] : $data['username'];

        unset($data['foto_profil']);
        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $this->simpanFoto($request->file('foto_profil'));
        }

        // password di-hash otomatis oleh cast; tanggal_daftar diisi oleh booted() di model
        Akun::create($data);

        return redirect()->route('admin.akun')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    /** GET /admin/akun/{akun}/edit */
    public function edit(Akun $akun): View
    {
        return view('admin.akun.edit', compact('akun'));
    }

    /** PUT /admin/akun/{akun} */
    public function update(Request $request, Akun $akun): RedirectResponse
    {
        $data = $request->validate($this->aturan($akun), Pesan::pesan(), Pesan::atribut());

        $data['name'] = filled($data['name'] ?? null) ? $data['name'] : $data['username'];

        // Admin tidak boleh menurunkan level akunnya sendiri (supaya tidak terkunci)
        if ($akun->is($request->user()) && $data['level'] !== 'admin') {
            return back()->withInput()
                ->withErrors(['level' => 'Anda tidak bisa menurunkan level akun Anda sendiri.']);
        }

        // Password kosong = tidak diganti
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        unset($data['foto_profil']);
        if ($request->hasFile('foto_profil')) {
            $this->hapusFile($akun->foto_profil);
            $data['foto_profil'] = $this->simpanFoto($request->file('foto_profil'));
        }

        $akun->update($data);

        return redirect()->route('admin.akun')->with('sukses', 'Akun berhasil diubah.');
    }

    /** DELETE /admin/akun/{akun} */
    public function destroy(Request $request, Akun $akun): RedirectResponse
    {
        if ($akun->is($request->user())) {
            return back()->with('galat', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }

        $nama = $akun->name;
        $foto = $akun->foto_profil;

        try {
            $akun->delete();
        } catch (QueryException $e) {
            return back()->with('galat', 'Akun tidak bisa dihapus karena masih memiliki karya, komentar, atau like.');
        }

        $this->hapusFile($foto);
        LogAktivitas::catat($request->user(), 'Hapus', 'Menghapus akun “'.$nama.'”');

        return redirect()->route('admin.akun')->with('sukses', 'Akun berhasil dihapus.');
    }

    /** Aturan validasi (username dan password disamakan dengan halaman Signup). */
    private function aturan(?Akun $akun = null): array
    {
        return [
            'name'        => ['nullable', 'string', 'max:100'],
            'username'    => ['required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii',
                              Rule::unique('akun', 'username')->ignore($akun?->id_akun, 'id_akun')],
            'password'    => [$akun ? 'nullable' : 'required', 'string', 'min:8', 'max:20'],
            'level'       => ['required', Rule::in(array_keys(Akun::LEVEL))],
            'bio'         => ['nullable', 'string', 'max:500'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $nama = Str::uuid()->toString().'.'.strtolower($file->extension());
        $file->move(public_path('uploads/profil'), $nama);

        return 'uploads/profil/'.$nama;
    }

    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            @unlink(public_path($path));
        }
    }
}