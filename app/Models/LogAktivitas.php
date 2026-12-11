<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LogAktivitas extends Model
{
    /** Warna badge kategori (kelas .kp-badge--* di kitapamer.css). Selain ini: abu-abu. */
    public const BADGE = [
        'Upload' => 'kp-badge--green',
        'Tambah Akun' => 'kp-badge--green',
        'Like' => 'kp-badge--blue',
        'Komentar' => 'kp-badge--blue',
        'Daftar' => 'kp-badge--blue',
        'Edit Akun' => 'kp-badge--blue',
        'Hapus' => 'kp-badge--red',
        'Hapus Akun' => 'kp-badge--red',
    ];

    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $timestamps = false;
    protected $dateFormat = 'Y-m-d H:i:s';

    protected $fillable = ['id_akun', 'id_karya', 'aksi', 'keterangan', 'waktu'];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    /** Catat aktivitas. aksi maks. 50 karakter, keterangan maks. 255 karakter (sesuai kolom). */
    public static function catat(?Akun $akun, string $aksi, ?string $keterangan = null, ?Karya $karya = null): void
    {
        static::create([
            'id_akun' => $akun?->id_akun,
            'id_karya' => $karya?->id_karya,
            'aksi' => Str::limit($aksi, 50, ''),
            'keterangan' => $keterangan === null ? null : Str::limit($keterangan, 252, '...'),
            'waktu' => now(),
        ]);
    }

    /**
     * Pencarian di halaman Log Aktivitas: judul/keterangan, kategori (aksi),
     * nama pengguna, dan tanggal. Tanggal bisa ditulis 25/10/2026, 25-10-2026,
     * 2026-10-25 (atau 2026-10), "hari ini", dan "kemarin".
     */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return $query;
        }

        $like = '%'.addcslashes($kata, '%_\\').'%';
        $tanggal = self::tanggalDariInput($kata);
        $awalan = preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $kata) ? $kata.'%' : null;

        return $query->where(function (Builder $w) use ($like, $tanggal, $awalan) {
            $w->where('keterangan', 'like', $like)
                ->orWhere('aksi', 'like', $like)
                ->orWhereHas('akun', fn (Builder $a) => $a
                    ->where('name', 'like', $like)
                    ->orWhere('username', 'like', $like));

            if ($tanggal) {
                $w->orWhereDate('waktu', $tanggal);
            }

            if ($awalan) {
                $w->orWhere('waktu', 'like', $awalan);
            }
        });
    }

    private static function tanggalDariInput(string $kata): ?string
    {
        $kecil = mb_strtolower($kata);

        if ($kecil === 'hari ini') {
            return today()->toDateString();
        }

        if ($kecil === 'kemarin') {
            return today()->subDay()->toDateString();
        }

        if (preg_match('#^(\d{1,2})[/\-.](\d{1,2})[/\-.](\d{4})$#', $kata, $m)
            && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        return null;
    }

    public function getBadgeClassAttribute(): string
    {
        return self::BADGE[$this->aksi] ?? '';
    }

    /** "10:24 WIB • Hari ini", "09:12 WIB • Kemarin", atau "10:24 WIB • 25 Okt 2026". */
    public function getWaktuLabelAttribute(): string
    {
        $waktu = $this->waktu;

        if (! $waktu) {
            return '-';
        }

        $hari = match (true) {
            $waktu->isToday() => 'Hari ini',
            $waktu->isYesterday() => 'Kemarin',
            default => $waktu->copy()->locale('id')->translatedFormat('j M Y'),
        };

        // Data lama hanya menyimpan tanggal (jam 00:00:00), jadi jamnya tidak ditampilkan.
        return $waktu->format('H:i:s') === '00:00:00'
            ? $hari
            : $waktu->format('H:i T').' • '.$hari;
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function karya(): BelongsTo
    {
        return $this->belongsTo(Karya::class, 'id_karya', 'id_karya');
    }
}

