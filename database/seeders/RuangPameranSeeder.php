<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi database dengan data awal KitaPamer (diambil dari dump ruang_pameran.sql):
 * kategori, akun, karya, kolaborator, komentar, like, dan log aktivitas.
 *
 * ID asli dipertahankan supaya relasi antar tabel tetap benar. Memakai insertOrIgnore,
 * jadi aman dijalankan lagi (baris yang sudah ada dilewati, tidak diduplikasi).
 *
 *   php artisan migrate --seed          # database baru
 *   php artisan db:seed                 # database sudah dimigrasi
 *
 * Login contoh (password HANYA untuk demo/pengembangan, jangan dipakai di server sungguhan):
 *   admin / admin123
 *   tamu, diva, zakky, ayunda, farras, candra, zahra / password
 *
 * Catatan: file gambar karya ada di public/uploads/ (tidak ikut git). Karya yang
 * file-nya tidak ada akan tampil dengan placeholder.
 */
class RuangPameranSeeder extends Seeder
{
    /** Urutan penting: tabel induk dulu supaya foreign key terpenuhi. */
    private const KOLOM = [
        'kategori' => ['id_kategori', 'jenis_kategori'],
        'akun' => ['id_akun', 'name', 'username', 'password', 'level', 'bio', 'jurusan', 'program_studi', 'foto_profil', 'tanggal_daftar'],
        'karya' => ['id_karya', 'id_akun', 'judul', 'deskripsi', 'tools', 'file_karya', 'tanggal_upload', 'thumbnail'],
        'karya_kategori' => ['id_karya', 'id_kategori'],
        'kolaborator' => ['id_karya', 'id_akun'],
        'komentar' => ['id_komentar', 'id_akun', 'id_karya', 'isi_komentar', 'tanggal_komentar'],
        'like_karya' => ['id_like', 'id_akun', 'id_karya', 'tanggal_like'],
        'log_aktivitas' => ['id_log', 'id_akun', 'id_karya', 'aksi', 'keterangan', 'waktu'],
    ];

    public function run(): void
    {
        foreach (self::KOLOM as $tabel => $kolom) {
            $baris = array_map(
                fn (array $nilai) => array_combine($kolom, $nilai),
                $this->{'data'.str_replace('_', '', ucwords($tabel, '_'))}()
            );

            foreach (array_chunk($baris, 100) as $potongan) {
                DB::table($tabel)->insertOrIgnore($potongan);
            }

            $this->command?->info("{$tabel}: ".count($baris).' baris');
        }
    }

    /** kategori: 13 baris */
    private function dataKategori(): array
    {
        return [
            // id_kategori, jenis_kategori
            [4, '3D'],
            [5, 'Animasi'],
            [11, 'Digital'],
            [2, 'Foto'],
            [1, 'Gambar/Ilustrasi'],
            [8, 'Logo'],
            [6, 'Poster'],
            [9, 'Typography'],
            [7, 'UI/UX'],
            [3, 'Video'],
            [10, 'Web'],
        ];
    }

    /** akun: 8 baris */
    private function dataAkun(): array
    {
        return [
            // id_akun, name, username, password, level, bio, jurusan, program_studi, foto_profil, tanggal_daftar
            [2, 'Admin KitaPamer', 'admin', '$2y$12$ym0JE/CMrPyWADKC9uwzVOqKYM0lgHW9F9FcbhqyV45TB68OIUUzO', 'admin', null, null, null, null, '2026-10-25'],
            [3, 'Tamu', 'tamu', '$2y$12$re0P9.B07Icu0xR8pI8eB.sWsVGUjvvbZO6f/8i9iRffkLmh.cTT2', 'user', null, null, null, null, '2026-10-25'],
            [4, 'Diva Maulana', '4342601045', '$2y$12$6y8lQlBaOL3sQTDw8mZ5EuUP3nIGQlhMbvbgIdRk36FFYCdSB6eHm', 'mahasiswa', 'Learning, creating, and growing through every experience.', 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
            [5, 'Zakky Mubarraq', '4342601043', '$2y$12$Y3n2ziqcYxiGm2yv69HMze/nWQBKDlyZ19PTsKHEIUcfvgR48y8/i', 'mahasiswa', 'Learning, creating, and growing through every experience.', 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
            [6, 'Ayunda Tiara R.', '4342601049', '$2y$12$r8aZDSZHICvJpZ6zw4SYrOSlqkUuNpKLLxr/CWeQ5zKP1s/IUElWO', 'mahasiswa', 'Learning, creating, and growing through every experience.', 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
            [7, 'Farras Radithya', '4342601042', '$2y$12$EDe.j9RKx7OemGP1K1SeOOP0ziGlqts.LhYhn4j07YM0t8XjJfoKK', 'mahasiswa', 'Learning, creating, and growing through every experience.', 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
            [8, 'Candra Winata', '4342601044', '$2y$12$epJ7maeTsTcIEOzv7TtwTeh60k3wE.65QGaZ4xRQgpRjan8ePLqp2', 'mahasiswa', 'Learning, creating, and growing through every experience.', 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
            [11, 'E. Zahra', '4342601053', '$2y$12$rcEs46rvrRfJ6UUaV0UFXedDkH21IehR7ku2wOLey1RJKRc73OIza', 'mahasiswa', null, 'Teknik Informatika', 'Rekayasa Perangkat Lunak', null, '2026-10-25'],
        ];
    }

    /** karya: 14 baris */
    private function dataKarya(): array
    {
        return [
            // id_karya, id_akun, judul, deskripsi, tools, file_karya, tanggal_upload, thumbnail
            [1, 5, 'Echoes of Lights', 'The light that shines on dreams', 'Procreate', 'uploads/karya/demo-1.jpg', '2026-10-25', null],
            [2, 4, 'Among the Flowers', 'Soothing natural beauty', 'Photoshop', 'uploads/karya/demo-2.jpg', '2026-10-25', null],
            [4, 5, 'Pinky Ribbon Cat', 'Pinky cat for pinky boy.', 'Illustrator', 'uploads/karya/demo-4.jpg', '2026-10-25', null],
            [5, 4, 'Dirty Mirror', 'Dirtiest side of person', 'Photoshop', 'uploads/karya/demo-5.jpg', '2026-10-25', null],
            [6, 6, 'The Swing', 'Beauty on the swing', 'Procreate', 'uploads/karya/demo-6.jpg', '2026-10-25', null],
            [7, 5, 'The Mountain', 'Highest thing and beauty at the same time', 'Lightroom', 'uploads/karya/demo-7.jpg', '2026-10-25', null],
            [8, 4, 'The Journey', 'Flowing adventure', 'Lightroom', 'uploads/karya/demo-8.jpg', '2026-10-25', null],
            [9, 6, 'Framing Beauty', 'Beauty memorable per frame', 'Lightroom', 'uploads/karya/demo-9.jpg', '2026-10-25', null],
            [10, 7, 'Traces by the Lake', 'Mysterious traces was found by the lake', 'Premiere Pro', 'uploads/karya/demo-10.mp4', '2026-10-25', null],
            [11, 4, 'Kucing Beyblade', 'Kucingnya bisa mutar-mutar like a beyblade.', 'Photoshop, Figma', 'uploads/karya/demo-11.jpg', '2026-10-25', null],
            [12, 4, 'Poster B', 'Poster kegiatan kampus', 'Illustrator', 'uploads/karya/demo-12.jpg', '2026-10-25', null],
            [13, 4, 'Poster C', 'Poster seminar teknologi', 'Illustrator', 'uploads/karya/demo-13.jpg', '2026-10-25', null],
            [14, 4, 'Poster D', 'Poster lomba desain', 'Illustrator', 'uploads/karya/demo-14.jpg', '2026-10-25', null],
            [15, 5, 'drawio', 'testing drawio', 'drawio', 'uploads/karya/94ea53b8-8a6b-4290-a484-9347106b22ee.png', '2026-10-25', 'uploads/thumbnail/9a52e7a9-5543-4537-bee9-f9ae68f0d74d.png'],
        ];
    }

    /** karya_kategori: 13 baris */
    private function dataKaryaKategori(): array
    {
        return [
            // id_karya, id_kategori
            [1, 1],
            [2, 1],
            [4, 1],
            [5, 1],
            [6, 1],
            [7, 2],
            [8, 2],
            [9, 2],
            [10, 3],
            [12, 6],
            [13, 6],
            [14, 6],
            [15, 10],
        ];
    }

    /** kolaborator: 2 baris */
    private function dataKolaborator(): array
    {
        return [
            // id_karya, id_akun
            [11, 5],
            [15, 4],
        ];
    }

    /** komentar: 19 baris */
    private function dataKomentar(): array
    {
        return [
            // id_komentar, id_akun, id_karya, isi_komentar, tanggal_komentar
            [1, 4, 1, 'Wow keren banget sih ini!!!', '2026-10-25'],
            [2, 3, 1, 'Sebuah mahakarya', '2026-10-25'],
            [6, 6, 4, 'Sebuah mahakarya', '2026-10-25'],
            [7, 3, 4, 'Suka banget sama komposisinya', '2026-10-25'],
            [8, 4, 4, 'Suka banget sama komposisinya', '2026-10-25'],
            [9, 3, 5, 'Detailnya rapi, mantap!', '2026-10-25'],
            [10, 5, 5, 'ini sih gila!! tetap konsisten bung', '2026-10-25'],
            [11, 6, 8, 'Sebuah mahakarya', '2026-10-25'],
            [12, 8, 8, 'Detailnya rapi, mantap!', '2026-10-25'],
            [13, 7, 9, 'ini sih gila!! tetap konsisten bung', '2026-10-25'],
            [14, 3, 10, 'Wow keren banget sih ini!!!', '2026-10-25'],
            [15, 8, 10, 'Wow keren banget sih ini!!!', '2026-10-25'],
            [16, 3, 11, 'ini sih gila!! tetap konsisten bung', '2026-10-25'],
            [17, 2, 11, 'Detailnya rapi, mantap!', '2026-10-25'],
            [18, 7, 13, 'Sebuah mahakarya', '2026-10-25'],
            [19, 5, 13, 'Detailnya rapi, mantap!', '2026-10-25'],
            [20, 3, 13, 'Suka banget sama komposisinya', '2026-10-25'],
            [21, 6, 14, 'Wow keren banget sih ini!!!', '2026-10-25'],
            [22, 7, 14, 'Suka banget sama komposisinya', '2026-10-25'],
        ];
    }

    /** like_karya: 33 baris */
    private function dataLikeKarya(): array
    {
        return [
            // id_like, id_akun, id_karya, tanggal_like
            [1, 7, 2, '2026-10-25'],
            [2, 6, 2, '2026-10-25'],
            [9, 7, 4, '2026-10-25'],
            [10, 3, 4, '2026-10-25'],
            [11, 8, 4, '2026-10-25'],
            [12, 6, 4, '2026-10-25'],
            [13, 2, 4, '2026-10-25'],
            [14, 4, 4, '2026-10-25'],
            [15, 2, 5, '2026-10-25'],
            [16, 5, 5, '2026-10-25'],
            [17, 3, 5, '2026-10-25'],
            [18, 8, 5, '2026-10-25'],
            [19, 7, 5, '2026-10-25'],
            [20, 4, 5, '2026-10-25'],
            [21, 2, 6, '2026-10-25'],
            [22, 3, 6, '2026-10-25'],
            [23, 4, 6, '2026-10-25'],
            [24, 7, 6, '2026-10-25'],
            [25, 2, 7, '2026-10-25'],
            [26, 7, 7, '2026-10-25'],
            [27, 8, 8, '2026-10-25'],
            [28, 6, 8, '2026-10-25'],
            [29, 4, 8, '2026-10-25'],
            [30, 3, 9, '2026-10-25'],
            [31, 7, 9, '2026-10-25'],
            [32, 8, 9, '2026-10-25'],
            [33, 2, 9, '2026-10-25'],
            [34, 6, 9, '2026-10-25'],
            [35, 3, 13, '2026-10-25'],
            [36, 5, 13, '2026-10-25'],
            [37, 7, 13, '2026-10-25'],
            [39, 8, 14, '2026-10-25'],
            [41, 5, 15, '2026-10-25'],
        ];
    }

    /** log_aktivitas: 28 baris */
    private function dataLogAktivitas(): array
    {
        return [
            // id_log, id_akun, id_karya, aksi, keterangan, waktu (tanggal + jam)
            [1, null, null, 'Daftar', 'Membuat akun baru', '2026-10-25 08:17:00'],
            [2, 5, 1, 'Upload', 'Mengunggah karya “Echoes of Lights”', '2026-10-25 08:34:00'],
            [3, 4, 2, 'Upload', 'Mengunggah karya “Among the Flowers”', '2026-10-25 08:51:00'],
            [4, 6, null, 'Upload', 'Mengunggah karya “A Moment in Focus”', '2026-10-25 09:08:00'],
            [5, 5, 4, 'Upload', 'Mengunggah karya “Pinky Ribbon Cat”', '2026-10-25 09:25:00'],
            [6, 4, 5, 'Upload', 'Mengunggah karya “Dirty Mirror”', '2026-10-25 09:42:00'],
            [7, 6, 6, 'Upload', 'Mengunggah karya “The Swing”', '2026-10-25 09:59:00'],
            [8, 5, 7, 'Upload', 'Mengunggah karya “The Mountain”', '2026-10-25 10:16:00'],
            [9, 4, 8, 'Upload', 'Mengunggah karya “The Journey”', '2026-10-25 10:33:00'],
            [10, 6, 9, 'Upload', 'Mengunggah karya “Framing Beauty”', '2026-10-25 10:50:00'],
            [11, 7, 10, 'Upload', 'Mengunggah karya “Traces by the Lake”', '2026-10-25 11:07:00'],
            [12, 4, 11, 'Upload', 'Mengunggah karya “Kucing Beyblade”', '2026-10-25 11:24:00'],
            [13, 4, 12, 'Upload', 'Mengunggah karya “Poster B”', '2026-10-25 11:41:00'],
            [14, 4, 13, 'Upload', 'Mengunggah karya “Poster C”', '2026-10-25 11:58:00'],
            [15, 4, 14, 'Upload', 'Mengunggah karya “Poster D”', '2026-10-25 12:15:00'],
            [16, 4, 14, 'Like', 'Menyukai karya “Poster D”', '2026-10-25 12:32:00'],
            [17, null, null, 'Daftar', 'Membuat akun baru', '2026-10-25 12:49:00'],
            [18, 5, 15, 'Upload', 'Mengunggah karya “drawio”', '2026-10-25 13:06:00'],
            [19, 5, 15, 'Komentar', 'Mengomentari karya “drawio”', '2026-10-25 13:23:00'],
            [20, 5, 15, 'Like', 'Menyukai karya “drawio”', '2026-10-25 13:40:00'],
            [21, 2, null, 'Hapus', 'Menghapus karya “A Moment in Focus”', '2026-10-25 13:57:00'],
            [22, 2, null, 'Tambah Akun', 'Menambahkan akun test', '2026-10-25 14:14:00'],
            [23, 2, null, 'Hapus Akun', 'Menghapus akun test', '2026-10-25 14:31:00'],
            [24, 11, null, 'Daftar', 'Membuat akun baru', '2026-10-25 14:48:00'],
            [25, 2, null, 'Edit Akun', 'Mengubah akun Zahra', '2026-10-25 15:05:00'],
            [26, 2, null, 'Hapus Akun', 'Menghapus akun testing', '2026-10-25 15:22:00'],
            [27, 2, null, 'Edit Akun', 'Mengubah akun zahra', '2026-10-26 15:39:00'],
            [28, 5, 15, 'Hapus', 'Menghapus komentar di “drawio”', '2026-10-28 15:56:00'],
        ];
    }
}
