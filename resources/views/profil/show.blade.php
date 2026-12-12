@extends('layouts.app')
@section('title', $akun->name)

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}?v={{ @filemtime(public_path('css/profil.css')) }}">
@endpush

@section('content')
    <div class="kp-container py-4 py-md-5">

        {{-- Kepala profil --}}
        <section class="kp-profil-kepala">
            @include('profil._avatar', ['akun' => $akun, 'ukuran' => 'lg'])

            <div class="kp-profil-info">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h1 class="kp-page-title mb-0">{{ $akun->name }}</h1>
                    <span class="kp-profil-level kp-profil-level--{{ $akun->level }}">{{ $akun->label_level }}</span>
                </div>
                <p class="kp-profil-username">{{ '@' . $akun->username }}</p>

                @if ($akun->bio)
                    <p class="kp-profil-bio">{{ $akun->bio }}</p>
                @elseif ($milikSendiri)
                    <p class="kp-profil-bio kp-profil-bio--kosong">Kamu belum menulis deskripsi. Isi di Pengaturan Akun.</p>
                @endif

                <ul class="kp-profil-detail">
                    @if ($akun->jurusan)
                        <li><strong>Jurusan</strong> {{ $akun->jurusan }}</li>
                    @endif
                    @if ($akun->program_studi)
                        <li><strong>Prodi</strong> {{ $akun->program_studi }}</li>
                    @endif
                    <li><strong>Bergabung</strong>
                        {{ $akun->tanggal_daftar ? \Carbon\Carbon::parse($akun->tanggal_daftar)->locale('id')->translatedFormat('j F Y') : '-' }}                    </li>
                    </li>    
            </ul>

                @if ($milikSendiri)
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('profil.edit') }}" class="btn btn-primary">Edit profil</a>
                        <a href="{{ route('pengaturan') }}" class="btn btn-outline-secondary">Pengaturan akun</a>
                    </div>
                @endif
            </div>
        </section>

        {{-- Statistik --}}
        <section class="row g-3 mt-1" aria-label="Statistik">
            @foreach ([['karya', 'Karya'], ['like', 'Like diterima'], ['komentar', 'Komentar'], ['kolaborasi', 'Kolaborasi']] as [$kunci, $label])
                <div class="col-6 col-md-3">
                    <div class="kp-stat">
                        <span class="kp-stat__angka">{{ $statistik[$kunci] }}</span>
                        <span class="kp-stat__label">{{ $label }}</span>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Karya --}}
        <section class="mt-5">
            <h2 class="h4 fw-bold mb-3">Karya <small class="text-muted fw-normal">({{ $karya->count() }})</small></h2>

            @forelse ($karya as $item)
                @if ($loop->first)
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">@endif
                    <div class="col">@include('partials.karya-card', ['karya' => $item])</div>
                    @if ($loop->last)
                    </div>@endif
            @empty
                <div class="kp-profil-kosong">
                    <p class="mb-2">
                        {{ $milikSendiri ? 'Kamu belum mengunggah karya.' : $akun->name . ' belum mengunggah karya.' }}</p>
                    @if ($milikSendiri && $akun->isMahasiswa())
                        <a href="{{ route('karya.create') }}" class="btn btn-primary btn-sm">Unggah karya</a>
                    @endif
                </div>
            @endforelse
        </section>

        {{-- Kolaborasi --}}
        @if ($kolaborasi->isNotEmpty())
            <section class="mt-5">
                <h2 class="h4 fw-bold mb-3">Kolaborasi <small class="text-muted fw-normal">({{ $kolaborasi->count() }})</small>
                </h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($kolaborasi as $item)
                        <div class="col">@include('partials.karya-card', ['karya' => $item])</div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection