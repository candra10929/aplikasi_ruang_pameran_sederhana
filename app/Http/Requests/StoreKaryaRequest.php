<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreKaryaRequest extends FormRequest
{
    /** MIME yang diizinkan (isi file, bukan ekstensi). */
    public const ALLOWED_MIMES = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4',
    ];

    public const MAX_SIZE_KB = 50 * 1024; // 50 MB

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

        $this->merge([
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
            'collaborators'   => ['nullable', 'array', 'max:10'],
            'collaborators.*' => ['string', 'max:30'],
            'file'        => [
                'required',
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
            'file.required'        => 'File karya belum dipilih.',
            'file.file'            => 'Gagal menerima file.',
            'file.uploaded'        => 'Ukuran file melebihi batas.',
            'file.max'             => 'Ukuran file melebihi 50 MB.',
            'file.mimetypes'       => 'Format file tidak didukung. Gunakan JPG, PNG, GIF, WEBP, atau MP4.',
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