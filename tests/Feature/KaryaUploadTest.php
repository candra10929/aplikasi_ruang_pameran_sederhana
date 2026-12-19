<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Karya;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class KaryaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function mahasiswa(): Akun
    {
        return Akun::create([
            'name' => 'Mahasiswa Uji',
            'username' => 'mhs'.random_int(100, 999),
            'password' => 'password',
            'level' => 'mahasiswa',
        ]);
    }

    /** @param  array<int,int>  $kategori id_kategori yang dikirim sebagai category[] */
    private function payload(array $kategori, array $override = []): array
    {
        return array_merge([
            'title'         => 'The Fool',
            'description'   => 'Ilustrasi kartu tarot.',
            'category'      => $kategori,
            'tools'         => json_encode(['Procreate', 'Photoshop']),
            'collaborators' => json_encode([]),
            'file'          => UploadedFile::fake()->image('karya.jpg', 600, 400),
        ], $override);
    }

    public function test_halaman_unggah_menampilkan_kategori_sebagai_checkbox(): void
    {
        Kategori::create(['jenis_kategori' => 'Ilustrasi']);

        $this->actingAs($this->mahasiswa())
            ->get(route('karya.create'))
            ->assertOk()
            ->assertSee('Unggah Karya Anda')
            ->assertSee('name="category[]"', false)
            ->assertSee('Ilustrasi');
    }

    public function test_unggah_dengan_beberapa_kategori_tersimpan_di_pivot(): void
    {
        $a = Kategori::create(['jenis_kategori' => 'Ilustrasi']);
        $b = Kategori::create(['jenis_kategori' => 'Poster']);

        $res = $this->actingAs($this->mahasiswa())
            ->postJson(route('karya.store'), $this->payload([$a->id_kategori, $b->id_kategori]));

        $res->assertCreated()->assertJson(['ok' => true]);

        $karya = Karya::firstOrFail();
        $this->assertEqualsCanonicalizing(
            [$a->id_kategori, $b->id_kategori],
            $karya->kategori()->pluck('kategori.id_kategori')->all()
        );

        @unlink(public_path($karya->file_karya));
    }

    public function test_format_tidak_didukung_ditolak(): void
    {
        $k = Kategori::create(['jenis_kategori' => 'Ilustrasi']);

        $this->actingAs($this->mahasiswa())
            ->postJson(route('karya.store'), $this->payload([$k->id_kategori], [
                'file' => UploadedFile::fake()->create('dok.pdf', 10, 'application/pdf'),
            ]))->assertStatus(422)->assertJsonValidationErrors('file');

        $this->assertDatabaseCount('karya', 0);
    }

    public function test_kategori_wajib_minimal_satu(): void
    {
        $this->actingAs($this->mahasiswa())
            ->postJson(route('karya.store'), $this->payload([]))
            ->assertStatus(422)->assertJsonValidationErrors('category');

        $this->assertDatabaseCount('karya', 0);
    }

    public function test_kategori_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->mahasiswa())
            ->postJson(route('karya.store'), $this->payload([9999]))
            ->assertStatus(422)->assertJsonValidationErrors('category.0');

        $this->assertDatabaseCount('karya', 0);
    }

    public function test_kategori_melebihi_batas_ditolak(): void
    {
        $ids = [];
        for ($i = 1; $i <= 6; $i++) {
            $ids[] = Kategori::create(['jenis_kategori' => "Kategori $i"])->id_kategori;
        }

        $this->actingAs($this->mahasiswa())
            ->postJson(route('karya.store'), $this->payload($ids))
            ->assertStatus(422)->assertJsonValidationErrors('category');
    }
}
