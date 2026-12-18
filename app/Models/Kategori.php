<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = ['jenis_kategori'];

    /** Karya-karya dalam kategori ini (tabel pivot karya_kategori) */
    public function karya(): BelongsToMany
    {
        return $this->belongsToMany(Karya::class, 'karya_kategori', 'id_kategori', 'id_karya');
    }
}