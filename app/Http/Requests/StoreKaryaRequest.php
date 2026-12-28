<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreKaryaRequest extends FormRequest
{
    /** MIME yang diizinkan (isi file, bukan ekstensi). */
    public const ALLOWED_MIMES = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
    ];

    public const MAX_SIZE_KB = 20 * 1024; // 20 MB

    /** Link YouTube yang diterima; grup pertama = ID video. Samakan dengan upload.js */
    public const POLA_YOUTUBE = '~^(?:https?://)?(?:(?:www\.|m\.)?youtube\.com/(?:watch\?(?:[^#\s]*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#/]\S*)?$~';

    /** Jumlah kategori maksimal per karya. */
    public const MAX_KATEGORI = 5;

    /** Hanya akun mahasiswa yang boleh mengunggah karya. */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isMahasiswa();
    }

    /** upload.js mengirim collaborators sebagai JSON string, mis. ["Budi","Sari"]. */
    protected function prepareForValidation(): void
    {
        $raw = $this->input('collaborators');
        $names = is_string($raw) ? json_decode($raw, true) : $raw;
        if (!is_array($names)) {
            $names = [];
        }

        $names = collect($names)
            ->filter(fn ($t) => is_scalar($t))
            ->map(fn ($t) => mb_substr(trim((string) $t), 0, 30))
            ->filter()
            ->unique()
            ->take(10)
            ->values()
            ->all();

        // Kategori boleh lebih dari satu; nilai tunggal tetap diterima dan dibungkus jadi array
        $kategori = $this->input('category');
        $kategori = is_array($kategori) ? $kategori : ($kategori === null || $kategori === '' ? [] : [$kategori]);

        // upload.js mengirim tools sebagai JSON string; disimpan sebagai "Procreate, Photoshop"
        $tools = $this->input('tools');
        if (is_string($tools)) {
            $tools = json_decode($tools, true) ?? explode(',', $tools);
        }
        $tools = collect(is_array($tools) ? $tools : [])
            ->filter(fn ($t) => is_scalar($t))
            ->map(fn ($t) => trim((string) $t))
            ->filter()
            ->unique()
            ->implode(', ');

        $this->merge([
            'tools'         => $tools === '' ? null : $tools,
            'collaborators' => $names,
            'category'      => array_values($kategori),
        ]);
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'category'    => ['required', 'array', 'min:1', 'max:' . self::MAX_KATEGORI],
            'category.*'  => ['integer', 'distinct', 'exists:kategori,id_kategori'],
            'tools'       => ['nullable', 'string', 'max:200'],
            'collaborators'   => ['nullable', 'array', 'max:10'],
            'collaborators.*' => ['string', 'max:30'],
            // Isi salah satu: file gambar ATAU link YouTube
            'youtube_url' => ['nullable', 'required_without:file', 'prohibits:file', 'string', 'max:200', 'regex:' . self::POLA_YOUTUBE],
            'file'        => [
                'nullable',
                'required_without:youtube_url',
                'file',
                'max:' . self::MAX_SIZE_KB,
                'mimetypes:' . implode(',', self::ALLOWED_MIMES),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul wajib diisi (maksimal 100 karakter).',
            'title.max'            => 'Judul wajib diisi (maksimal 100 karakter).',
            'description.required' => 'Deskripsi wajib diisi (maksimal 1000 karakter).',
            'description.max'      => 'Deskripsi wajib diisi (maksimal 1000 karakter).',
            'category.required'    => 'Pilih minimal satu kategori.',
            'category.min'         => 'Pilih minimal satu kategori.',
            'category.array'       => 'Kategori tidak valid.',
            'category.max'         => 'Pilih maksimal ' . self::MAX_KATEGORI . ' kategori.',
            'category.*.integer'   => 'Kategori tidak valid.',
            'category.*.distinct'  => 'Kategori tidak boleh dipilih dua kali.',
            'category.*.exists'    => 'Kategori tidak valid.',
            'file.required_without' => 'Pilih file gambar atau isi link YouTube.',
            'youtube_url.required_without' => 'Pilih file gambar atau isi link YouTube.',
            'youtube_url.prohibits' => 'Pilih salah satu: file gambar atau link YouTube.',
            'youtube_url.regex'    => 'Link YouTube tidak valid.',
            'youtube_url.max'      => 'Link YouTube terlalu panjang.',
            'tools.max'            => 'Tools maksimal 200 karakter.',
            'file.file'            => 'Gagal menerima file.',
            'file.uploaded'        => 'Ukuran file melebihi batas.',
            'file.max'             => 'Ukuran file melebihi 20 MB.',
            'file.mimetypes'       => 'Format file tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.',
        ];
    }

    /** Pastikan file gambar benar-benar bisa dibaca sebagai gambar. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('file')) {
                    return;
                }
                $file = $this->file('file');
                if (
                    $file && $file->isValid()
                    && str_starts_with((string) $file->getMimeType(), 'image/')
                    && @getimagesize($file->getRealPath()) === false
                ) {
                    $validator->errors()->add('file', 'File gambar rusak atau tidak valid.');
                }
            },
        ];
    }
}