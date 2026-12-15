<?php

namespace Tests\Feature;

use App\Models\Karya;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KaryaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'title'       => 'The Fool',
            'description' => 'Ilustrasi kartu tarot.',
            'category'    => 'ilustrasi',
            'tools'       => json_encode(['Procreate', 'Photoshop']),
            'collaborators' => json_encode(['Budi', 'Sari']),
            'file'        => UploadedFile::fake()->image('karya.jpg', 600, 400),
        ], $override);
    }

    public function test_halaman_unggah_tampil(): void
    {
        $this->get(route('karya.create'))->assertOk()->assertSee('Unggah Karya Anda');
    }

    public function test_unggah_berhasil(): void
    {
        Storage::fake('public');

        $res = $this->postJson(route('karya.store'), $this->payload());

        $res->assertCreated()->assertJson(['ok' => true]);
        $karya = Karya::firstOrFail();
        $this->assertSame(['Budi', 'Sari'], $karya->collaborators);
        Storage::disk('public')->assertExists('karya/' . $karya->file_name);
    }

    public function test_format_tidak_didukung_ditolak(): void
    {
        Storage::fake('public');

        $this->postJson(route('karya.store'), $this->payload([
            'file' => UploadedFile::fake()->create('dok.pdf', 10, 'application/pdf'),
        ]))->assertStatus(422)->assertJsonValidationErrors('file');

        $this->assertDatabaseCount('karya', 0);
    }

    public function test_kategori_tidak_valid_ditolak(): void
    {
        Storage::fake('public');

        $this->postJson(route('karya.store'), $this->payload(['category' => 'ngawur']))
            ->assertStatus(422)->assertJsonValidationErrors('category');
    }
}
