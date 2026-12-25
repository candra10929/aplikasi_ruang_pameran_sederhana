<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKaryaRequest;
use App\Models\Akun;
use App\Models\Karya;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\LikeKarya;
use App\Models\LogAktivitas;
use App\Support\Angka;
use App\Support\Pesan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class KaryaController extends Controller
{
    /** GET /karya/{karya} — halaman detail karya. */
    public function show(Request $request, Karya $karya): View
    {
        $uid = $request->user()->id_akun;

        $karya->load([
            'pemilik',
            'kategori',
            'kolaborator',
            'komentar' => fn ($q) => $q->with('akun')->latest('id_komentar'),
        ]);
        $karya->loadCount('likes');
        $karya->loadExists(['likes as disukai' => fn ($q) => $q->where('id_akun', $uid)]);

        $karyaAuthor = Karya::denganInfo($uid)
            ->where('id_akun', $karya->id_akun)
            ->where('id_karya', '!=', $karya->id_karya)
            ->latest('id_karya')
            ->limit(3)
            ->get();

        $karyaMahasiswa = Karya::denganInfo($uid)
            ->where('id_akun', '!=', $karya->id_akun)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('karya.show', compact('karya', 'karyaAuthor', 'karyaMahasiswa'));
    }

    /** GET /unggah — halaman Unggah Karya. */
    public function create(): View
    {
        return view('karya.create', [
            'kategori' => Kategori::orderBy('jenis_kategori')->get(),
        ]);
    }

    /** POST /karya — dipanggil upload.js lewat XHR. */
    public function store(StoreKaryaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $akun = $request->user();

        if ($request->hasFile('file')) {
            // Nama acak + ekstensi dari isi file → public/uploads/karya
            $path = $this->simpanFile($request->file('file'), 'karya');
        } else {
            // Video: yang disimpan hanya link YouTube (bentuk seragam), tanpa file
            preg_match(StoreKaryaRequest::POLA_YOUTUBE, $data['youtube_url'], $cocok);
            $path = 'https://www.youtube.com/watch?v='.$cocok[1];
        }

        try {
            // Karya + kategori (pivot karya_kategori) disimpan sekaligus: gagal satu, batal semua
            $karya = DB::transaction(function () use ($akun, $data, $path) {
                $karya = Karya::create([
                    'id_akun'    => $akun->id_akun,
                    'judul'      => $data['title'],
                    'deskripsi'  => $data['description'],
                    'tools'      => $data['tools'] ?? null,
                    'file_karya' => $path,
                ]);

                $karya->kategori()->sync($data['category']);

                return $karya;
            });

            // Kolaborator: nama/username yang diketik dicocokkan dengan tabel akun
            $kolab = $data['collaborators'] ?? [];
            if ($kolab) {
                $idKolab = Akun::where('level', 'mahasiswa')
                    ->where('id_akun', '!=', $akun->id_akun)
                    ->where(fn ($q) => $q->whereIn('username', $kolab)->orWhereIn('name', $kolab))
                    ->pluck('id_akun');

                $karya->kolaborator()->syncWithoutDetaching($idKolab);
            }

            LogAktivitas::catat($akun, 'Upload', 'Mengunggah karya “'.$karya->judul.'”', $karya);
        } catch (Throwable $e) {
            $this->hapusFile($path); // rollback file
            report($e);

            return response()->json([
                'ok' => false,
                'message' => 'Gagal menyimpan data karya.',
            ], 500);
        }

        return response()->json([
            'ok'       => true,
            'message'  => 'Karya berhasil diunggah.',
            'id'       => $karya->id_karya,
            'url'      => $karya->url_file,
            'redirect' => route('karya.show', $karya),
        ], 201);
    }

    /** DELETE /karya/{karya} — tombol Delete di halaman detail karya. */
    public function destroy(Request $request, Karya $karya): RedirectResponse
    {
        abort_unless($karya->bisaDihapusOleh($request->user()), 403, 'Anda tidak boleh menghapus karya ini.');

        $judul = $karya->judul;
        $this->hapusFile($karya->file_karya);
        $this->hapusFile($karya->thumbnail);
        $karya->delete();

        LogAktivitas::catat($request->user(), 'Hapus', 'Menghapus karya “'.$judul.'”');

        return redirect()->route('dashboard')->with('sukses', 'Karya berhasil dihapus.');
    }

    /** POST /karya/{karya}/like — suka / batal suka (toggle). Dipanggil kitapamer.js lewat fetch. */
    public function like(Request $request, Karya $karya): JsonResponse|RedirectResponse
    {
        $akun = $request->user();

        $like = LikeKarya::where('id_akun', $akun->id_akun)
            ->where('id_karya', $karya->id_karya)
            ->first();

        if ($like) {
            $like->delete();
            $disukai = false;
        } else {
            LikeKarya::create([
                'id_akun' => $akun->id_akun,
                'id_karya' => $karya->id_karya,
                'tanggal_like' => now()->toDateString(),
            ]);
            $disukai = true;

            LogAktivitas::catat($akun, 'Like', 'Menyukai karya “'.$karya->judul.'”', $karya);
        }

        $jumlah = $karya->likes()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'disukai' => $disukai,
                'jumlah' => $jumlah,
                'label' => Angka::ringkas($jumlah),
            ]);
        }

        return back(fallback: route('karya.show', $karya));
    }

    /** POST /karya/{karya}/komentar — kirim komentar dari form di halaman detail karya. */
    public function komentarStore(Request $request, Karya $karya): RedirectResponse
    {
        $data = $request->validate(
            ['isi_komentar' => ['required', 'string', 'max:200']],
            Pesan::pesan(),
            Pesan::atribut(),
        );

        $isi = trim($data['isi_komentar']);

        if ($isi === '') {
            return back()->withErrors(['isi_komentar' => 'Komentar wajib diisi.'])->withInput();
        }

        Komentar::create([
            'id_akun' => $request->user()->id_akun,
            'id_karya' => $karya->id_karya,
            'isi_komentar' => $isi,
            'tanggal_komentar' => now()->toDateString(),
        ]);

        LogAktivitas::catat($request->user(), 'Komentar', 'Mengomentari karya “'.$karya->judul.'”', $karya);

        return redirect()->to(route('karya.show', $karya).'#komentar')->with('sukses', 'Komentar terkirim.');
    }

    /** DELETE /komentar/{komentar} — boleh oleh admin, pemilik komentar, atau pemilik karya. */
    public function komentarDestroy(Request $request, Komentar $komentar): RedirectResponse
    {
        $akun = $request->user();
        $karya = $komentar->karya;

        abort_unless(
            $akun->isAdmin()
            || (int) $komentar->id_akun === (int) $akun->id_akun
            || ($karya && (int) $karya->id_akun === (int) $akun->id_akun),
            403,
            'Anda tidak boleh menghapus komentar ini.'
        );

        $komentar->delete();

        LogAktivitas::catat($akun, 'Hapus', 'Menghapus komentar pada karya “'.($karya->judul ?? '-').'”', $karya);

        return redirect()->to(route('karya.show', $karya).'#komentar')->with('sukses', 'Komentar dihapus.');
    }

    private function simpanFile($file, string $folder): string
    {
        $nama = Str::uuid()->toString().'.'.strtolower($file->extension());
        $file->move(public_path('uploads/'.$folder), $nama);

        return 'uploads/'.$folder.'/'.$nama;
    }

    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            @unlink(public_path($path));
        }
    }
}
