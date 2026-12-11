<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Halaman admin: Log Aktivitas (hanya level admin, diatur di routes/web.php). */
class LogController extends Controller
{
    /** Jumlah baris per halaman (sesuai desain: "Menampilkan 1–6 dari 24 aktivitas"). */
    private const PER_HALAMAN = 6;

    /** GET /admin/log?q=... */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $logs = $this->kueri($q)
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.log', compact('logs', 'q'));
    }

    /**
     * GET /admin/log/export?q=...&ids[]=1&ids[]=2
     * Unduh CSV. Mengikuti pencarian yang sedang aktif; kalau ada ids[]
     * (baris yang dicentang) hanya baris itu yang diekspor.
     */
    public function export(Request $request): StreamedResponse
    {
        $q = trim((string) $request->query('q', ''));
        $ids = array_values(array_filter(array_map('intval', (array) $request->query('ids', []))));

        $kueri = $this->kueri($q)->when($ids, fn (Builder $b) => $b->whereIn('id_log', $ids));
        $nama = 'log-aktivitas-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($kueri) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8 (tanda “ ” dsb.)

            fputcsv($out, ['ID', 'Waktu', 'Pengguna', 'Username', 'Level', 'Kategori', 'Detail'], ',', '"', '');

            foreach ($kueri->lazy(500) as $log) {
                fputcsv($out, array_map($this->aman(...), [
                    $log->id_log,
                    $log->waktu?->format('Y-m-d H:i:s'),
                    $log->akun?->name ?? 'Akun dihapus',
                    $log->akun?->username,
                    $log->akun?->label_level,
                    $log->aksi,
                    $log->keterangan,
                ]), ',', '"', '');
            }

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Kueri bersama untuk daftar & export: terbaru di atas, dengan filter pencarian. */
    private function kueri(string $q): Builder
    {
        return LogAktivitas::with('akun')
            ->cari($q)
            ->orderByDesc('waktu')
            ->orderByDesc('id_log');
    }

    /**
     * Cegah CSV injection: judul karya dibuat pengguna, jadi sel yang diawali
     * = + - @ diberi tanda ' agar tidak dieksekusi sebagai rumus oleh Excel.
     */
    private function aman(mixed $nilai): string
    {
        $nilai = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $nilai) ? "'".$nilai : $nilai;
    }
}
