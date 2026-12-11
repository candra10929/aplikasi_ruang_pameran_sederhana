<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\LogAktivitas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogAktivitasTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $level, string $nama = null): Akun
    {
        $nama ??= ucfirst($level).' Uji';

        return Akun::create([
            'name' => $nama,
            'username' => strtolower(str_replace(' ', '', $nama)).random_int(100, 999),
            'password' => 'password',
            'level' => $level,
        ]);
    }

    private function log(Akun $akun, string $aksi, string $ket, string $waktu = null): LogAktivitas
    {
        return LogAktivitas::create([
            'id_akun' => $akun->id_akun,
            'aksi' => $aksi,
            'keterangan' => $ket,
            'waktu' => $waktu ?? now(),
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.log'))->assertRedirect(route('login'));
        $this->get(route('admin.log.export'))->assertRedirect(route('login'));
    }

    public function test_bukan_admin_ditolak(): void
    {
        $this->actingAs($this->akun('mahasiswa'))->get(route('admin.log'))->assertForbidden();
        $this->actingAs($this->akun('user'))->get(route('admin.log.export'))->assertForbidden();
    }

    public function test_admin_melihat_log_dengan_info_pengguna_kategori_dan_jam(): void
    {
        $admin = $this->akun('admin');
        $ariana = $this->akun('user', 'Ariana Ross');
        $this->log($ariana, 'Like', 'Menyukai karya “Konsep UI Baru”', now()->setTime(10, 24));

        $this->actingAs($admin)->get(route('admin.log'))
            ->assertOk()
            ->assertSee('Aktivitas Admin')
            ->assertSee('Ariana Ross')
            ->assertSee('Pengguna')
            ->assertSee('kp-badge--blue', false)
            ->assertSee('Menyukai karya “Konsep UI Baru”')
            ->assertSee('10:24')
            ->assertSee('Hari ini')
            ->assertSee('Menampilkan 1–1 dari 1 aktivitas');
    }

    public function test_paginasi_enam_baris_dan_terbaru_di_atas(): void
    {
        $admin = $this->akun('admin');
        $u = $this->akun('user');
        for ($i = 1; $i <= 8; $i++) {
            $this->log($u, 'Like', "Aktivitas nomor $i", now()->subMinutes(10 - $i));
        }

        $this->actingAs($admin)->get(route('admin.log'))
            ->assertOk()
            ->assertSeeInOrder(['Aktivitas nomor 8', 'Aktivitas nomor 7', 'Aktivitas nomor 3'])
            ->assertDontSee('Aktivitas nomor 2')
            ->assertSee('Menampilkan 1–6 dari 8 aktivitas');

        $this->actingAs($admin)->get(route('admin.log', ['page' => 2]))
            ->assertSee('Aktivitas nomor 2')
            ->assertSee('Menampilkan 7–8 dari 8 aktivitas');
    }

    public function test_pencarian_berdasarkan_judul_kategori_nama_dan_tanggal(): void
    {
        $admin = $this->akun('admin');
        $nina = $this->akun('user', 'Nina Patel');
        $this->log($nina, 'Upload', 'Mengunggah karya “Brand Guidelines Q3”', '2026-10-25 09:12:00');
        $this->log($nina, 'Like', 'Menyukai karya “Kucing Beyblade”', '2026-11-02 08:41:00');

        $cari = fn (string $q) => $this->actingAs($admin)->get(route('admin.log', ['q' => $q]));

        $cari('Brand Guidelines')->assertSee('Brand Guidelines Q3')->assertDontSee('Kucing Beyblade');
        $cari('like')->assertSee('Kucing Beyblade')->assertDontSee('Brand Guidelines Q3');
        $cari('nina')->assertSee('Brand Guidelines Q3')->assertSee('Kucing Beyblade');
        $cari('25/10/2026')->assertSee('Brand Guidelines Q3')->assertDontSee('Kucing Beyblade');
        $cari('2026-11')->assertSee('Kucing Beyblade')->assertDontSee('Brand Guidelines Q3');
        $cari('tidak-ada-ini')->assertSee('Tidak ada aktivitas yang cocok');
    }

    public function test_data_lama_tanpa_jam_hanya_menampilkan_tanggal(): void
    {
        $admin = $this->akun('admin');
        $this->log($this->akun('user'), 'Upload', 'Data lama', '2026-10-25 00:00:00');

        $this->actingAs($admin)->get(route('admin.log'))
            ->assertSee('25 Okt 2026')
            ->assertDontSee('00:00');
    }

    public function test_export_csv_mengikuti_pencarian_dan_baris_terpilih(): void
    {
        $admin = $this->akun('admin');
        $u = $this->akun('user', 'Daniel Kim');
        $a = $this->log($u, 'Like', 'Menyukai karya “A”');
        $b = $this->log($u, 'Upload', 'Mengunggah karya “B”');
        $c = $this->log($u, 'Upload', '=HYPERLINK("http://jahat.test")');

        $res = $this->actingAs($admin)->get(route('admin.log.export'));
        $res->assertOk()->assertDownload();
        $isi = $res->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $this->assertStringContainsString('ID,Waktu,Pengguna,Username,Level,Kategori,Detail', $isi);
        $this->assertStringContainsString('Daniel Kim', $isi);
        // rumus dinetralkan (CSV injection)
        $this->assertStringContainsString("'=HYPERLINK", $isi);

        $filter = $this->actingAs($admin)->get(route('admin.log.export', ['q' => 'Like']))->streamedContent();
        $this->assertStringContainsString('“A”', $filter);
        $this->assertStringNotContainsString('“B”', $filter);

        $dipilih = $this->actingAs($admin)->get(route('admin.log.export', ['ids' => [$b->id_log]]))->streamedContent();
        $this->assertStringContainsString('“B”', $dipilih);
        $this->assertStringNotContainsString('“A”', $dipilih);
    }

    public function test_catat_menyimpan_jam_dan_keterangan_panjang_utuh(): void
    {
        $akun = $this->akun('user');
        $ket = 'Menambahkan komentar pada postingan “Dashboard Mobile Dengan Judul Yang Cukup Panjang”';
        $this->assertGreaterThan(50, mb_strlen($ket));

        $this->travelTo(now()->setTime(9, 58, 30));
        LogAktivitas::catat($akun, 'Komentar', $ket);

        $log = LogAktivitas::firstOrFail();
        $this->assertSame($ket, $log->keterangan);
        $this->assertSame('09:58:30', $log->waktu->format('H:i:s'));
    }

    public function test_signup_mencatat_log_daftar(): void
    {
        $this->post(route('register.proses'), ['usn' => 'budi_baru', 'pw' => 'rahasia123', 'kpw' => 'rahasia123'])
            ->assertRedirect('/login');

        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'Daftar', 'keterangan' => 'Membuat akun baru']);
    }
}
