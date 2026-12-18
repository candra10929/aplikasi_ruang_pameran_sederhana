<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Hubungan karya ↔ kategori diubah dari "satu kategori per karya"
 * (kolom karya.id_kategori) menjadi many-to-many lewat tabel pivot karya_kategori.
 *
 * up():   buat karya_kategori → salin data lama → hapus kolom karya.id_kategori
 * down(): kembalikan kolom karya.id_kategori (diisi satu kategori per karya) → hapus karya_kategori
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karya_kategori', function (Blueprint $table) {
            $table->integer('id_karya');
            $table->integer('id_kategori');

            // satu karya tidak boleh punya kategori yang sama dua kali
            $table->primary(['id_karya', 'id_kategori'], 'pk_karya_kategori');
            $table->index('id_kategori', 'idx_karya_kategori_kategori');

            $table->foreign('id_karya', 'fk_karyakategori_karya')
                ->references('id_karya')->on('karya')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kategori', 'fk_karyakategori_kategori')
                ->references('id_kategori')->on('kategori')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });

        // Pertahankan kategori yang sudah terpasang di karya lama
        DB::table('karya_kategori')->insertUsing(
            ['id_karya', 'id_kategori'],
            DB::table('karya')->whereNotNull('id_kategori')->select('id_karya', 'id_kategori')
        );

        Schema::table('karya', function (Blueprint $table) {
            // Di SQLite foreign key tidak punya nama, jadi dihapus lewat nama kolomnya
            $table->dropForeign($this->sqlite() ? ['id_kategori'] : 'fk_karya_kategori');
            $table->dropIndex('idx_karya_kategori');
            $table->dropColumn('id_kategori');
        });
    }

    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->integer('id_kategori')->nullable()->after('id_akun');
            $table->index('id_kategori', 'idx_karya_kategori');
            $table->foreign('id_kategori', 'fk_karya_kategori')
                ->references('id_kategori')->on('kategori')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        // Kolom lama hanya muat satu kategori: ambil yang paling kecil id-nya
        DB::table('karya_kategori')
            ->select('id_karya', DB::raw('MIN(id_kategori) as id_kategori'))
            ->groupBy('id_karya')
            ->get()
            ->each(fn ($baris) => DB::table('karya')
                ->where('id_karya', $baris->id_karya)
                ->update(['id_kategori' => $baris->id_kategori]));

        Schema::dropIfExists('karya_kategori');
    }

    private function sqlite(): bool
    {
        return DB::connection()->getDriverName() === 'sqlite';
    }
};
