@csrf

<div class="mb-4">
    <label for="jenis_kategori" class="form-label">Jenis Kategori</label>
    <input type="text" id="jenis_kategori" name="jenis_kategori" placeholder="Contoh: Poster"
           value="{{ old('jenis_kategori', $kategori->jenis_kategori) }}"
           class="form-control @error('jenis_kategori') is-invalid @enderror">
    @error('jenis_kategori') <div class="form-text-error">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-kp">Batal</a>
</div>