@extends('layouts.app')
@section('title', 'Edit Profil')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}?v={{ @filemtime(public_path('css/profil.css')) }}">
@endpush

@section('content')
    <div class="kp-container py-4 py-md-5">
        <a href="{{ route('profil.lihat', $akun->id_akun) }}" class="small">← Kembali ke profil</a>
        <h1 class="kp-page-title mt-2 mb-2">Edit Profil</h1>
        <p class="kp-page-sub mb-4">
            Ubah nama, foto, jurusan, dan program studi. Username, deskripsi, dan kata sandi ada di
            <a href="{{ route('pengaturan') }}">Pengaturan Akun</a>.
        </p>

        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="kp-settings-card"
            novalidate>
            @csrf
            @method('PUT')

            <div class="kp-foto-baris mb-4">
                <div id="pratinjau">@include('profil._avatar', ['akun' => $akun, 'ukuran' => 'lg'])</div>
                <div class="flex-grow-1">
                    <label class="form-label" for="foto_profil">Foto profil</label>
                    <input type="file" id="foto_profil" name="foto_profil"
                        class="form-control @error('foto_profil') is-invalid @enderror"
                        accept="image/png,image/jpeg,image/webp">
                    <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    @error('foto_profil')
                    <p class="form-text-error">{{ $message }}</p>@enderror

                    @if ($akun->foto_profil)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto"
                                @checked(old('hapus_foto'))>
                            <label class="form-check-label" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $akun->name) }}" maxlength="100" required>
                @error('name')
                <p class="form-text-error">{{ $message }}</p>@enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan"
                        class="form-control @error('jurusan') is-invalid @enderror"
                        value="{{ old('jurusan', $akun->jurusan) }}" maxlength="100">
                    @error('jurusan')
                    <p class="form-text-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="program_studi">Program studi</label>
                    <input type="text" id="program_studi" name="program_studi"
                        class="form-control @error('program_studi') is-invalid @enderror"
                        value="{{ old('program_studi', $akun->program_studi) }}" maxlength="100">
                    @error('program_studi')
                    <p class="form-text-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
                <a href="{{ route('profil.lihat', $akun->id_akun) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Pratinjau foto sebelum disimpan
        document.getElementById('foto_profil').addEventListener('change', (e) => {
            const file = e.target.files[0];
            const kotak = document.querySelector('#pratinjau .kp-avatar');
            if (!file || !file.type.startsWith('image/')) return;

            let img = kotak.querySelector('img');
            if (!img) {
                img = document.createElement('img');
                kotak.prepend(img);
            }
            img.src = URL.createObjectURL(file);
            kotak.setAttribute('data-ada-foto', '');
        });
    </script>
@endpush