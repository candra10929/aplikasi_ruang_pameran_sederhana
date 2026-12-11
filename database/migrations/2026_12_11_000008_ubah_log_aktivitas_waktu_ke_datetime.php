<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Halaman Log Aktivitas menampilkan jam ("10:24 WIB"), jadi kolom `waktu`
 * diubah dari DATE menjadi DATETIME. Kolom `keterangan` juga diperlebar
 * (sebelumnya 50 karakter) karena judul karya bisa panjang.
 *
 * Baris lama yang hanya punya tanggal otomatis menjadi jam 00:00:00;
 * tampilan menyembunyikan jam untuk data seperti itu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->dateTime('waktu')->useCurrent()->change();
            $table->string('keterangan', 255)->nullable()->change();
        });

        // SQLite menyimpan tanggal sebagai teks apa adanya, jadi lengkapi jamnya.
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::table('log_aktivitas')
                ->whereRaw('length(waktu) = 10')
                ->update(['waktu' => DB::raw("waktu || ' 00:00:00'")]);
        }
    }

    public function down(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->date('waktu')->useCurrent()->change();
            $table->string('keterangan', 50)->nullable()->change();
        });
    }
};
