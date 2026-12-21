@extends('layouts.app')
@section('title', $akun->name)

@section('content')
    <div class="kp-container py-4 py-md-5">
        <h1 class="kp-page-title mb-4">Profil</h1>

        <div class="row g-4 g-lg-5">
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                @if ($akun->foto_url)
                    <img src="{{ $akun->foto_url }}" alt="Foto profil {{ $akun->name }}" class="kp-profile-photo">
                @else
                    <div class="kp-profile-initial {{ $akun->warna_avatar }}">{{ $akun->inisial }}</div>
                @endif
            </div>

            <div class="col-12 col-md-8 col-lg-9">
                <div class="kp-profile-form">
                    <div class="mb-3">
                        <span class="kp-level-badge">{{ $akun->label_level }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="p-nama">Nama</label>
                        <input type="text" id="p-nama" class="form-control" value="{{ $akun->name }}" readonly tabindex="-1"
                            style="pointer-events: none;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="p-username">Nama Pengguna</label>
                        <input type="text" id="p-username" class="form-control" value="{{ $akun->username }}" readonly
                            tabindex="-1" style="pointer-events: none;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="p-bio">Deskripsi</label>
                        <textarea id="p-bio" class="form-control" rows="3" readonly tabindex="-1"
                            style="pointer-events: none;">{{ $akun->bio }}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="p-jurusan">Jurusan</label>
                            <input type="text" id="p-jurusan" class="form-control" value="{{ $akun->jurusan ?? '-' }}"
                                readonly tabindex="-1" style="pointer-events: none;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="p-prodi">Program Studi</label>
                            <input type="text" id="p-prodi" class="form-control" value="{{ $akun->program_studi ?? '-' }}"
                                readonly tabindex="-1" style="pointer-events: none;">
                        </div>
                    </div>
                </div>

                <p class="kp-page-sub small mb-3">
                    {{ $statistik['karya'] }} karya · {{ $statistik['like'] }} like diterima ·
                    {{ $statistik['komentar'] }} komentar · {{ $statistik['kolaborasi'] }} kolaborasi
                </p>

                @if ($milikSendiri)
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('profil.edit') }}" class="btn btn-primary">Edit profil</a>
                        <a href="{{ route('pengaturan') }}" class="btn btn-outline-kp">Pengaturan akun</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Karya --}}
        <section class="mt-5">
            <h2 class="h4 fw-bold mb-3">Karya ({{ $karya->count() }})</h2>

            @forelse ($karya as $item)
                @if ($loop->first)<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">@endif
                    <div class="col">@include('partials.karya-card', ['karya' => $item, 'pinInfo' => true, 'bisaPin' => $milikSendiri])</div>
                @if ($loop->last)</div>@endif
            @empty
                <div class="kp-empty">
                    <p class="mb-0">
                        {{ $milikSendiri ? 'Kamu belum mengunggah karya.' : $akun->name . ' belum mengunggah karya.' }}</p>
                </div>
            @endforelse

            @if ($milikSendiri && $akun->isMahasiswa())
                <a href="{{ route('karya.create') }}" class="btn btn-primary w-100 mt-4">Unggah karya</a>
            @endif
        </section>
        
        {{-- Kolaborasi --}}
        @if ($kolaborasi->isNotEmpty())
            <section class="mt-5">
                <h2 class="h4 fw-bold mb-3">Kolaborasi ({{ $kolaborasi->count() }})</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($kolaborasi as $item)
                        <div class="col">@include('partials.karya-card', ['karya' => $item])</div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection