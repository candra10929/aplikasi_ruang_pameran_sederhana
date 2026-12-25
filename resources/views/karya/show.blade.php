@extends('layouts.app')
@section('title', $karya->judul)

@section('content')
@php($akun = auth()->user())
<div class="kp-container pt-4">
    <section class="row g-4 g-lg-5">

        {{-- KIRI: gambar + aksi --}}
        <div class="col-lg-5">
            <div class="kp-detail__frame">
                <div class="kp-detail__image">
                    @if ($karya->youtube_id)
                        <iframe src="https://www.youtube-nocookie.com/embed/{{ $karya->youtube_id }}" title="{{ $karya->judul }}"
                            style="width: 100%; aspect-ratio: 16 / 9; border: 0;" referrerpolicy="strict-origin-when-cross-origin"
                            allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
                    @elseif ($karya->is_video)
                        <video src="{{ $karya->url_file }}" controls playsinline @if ($karya->thumbnail) poster="{{ asset($karya->thumbnail) }}" @endif></video>
                    @else
                        <img src="{{ $karya->url_file }}" alt="{{ $karya->judul }}" data-lightbox onerror="this.remove()">
                    @endif
                </div>
            </div>

            <div class="kp-detail__actions">
                @include('partials.like-btn', ['karya' => $karya, 'besar' => true])

                <button type="button" class="kp-icon-action" id="btnKomentar" aria-label="Tulis komentar"
                    aria-expanded="{{ $errors->has('isi_komentar') ? 'true' : 'false' }}" aria-controls="formKomentar">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16v12H8l-4 4V4z"/><path d="M8 9h8M8 12h5"/></svg>
                </button>

                <button type="button" class="kp-icon-action" data-copy-link aria-label="Salin tautan">
                    <svg viewBox="0 0 24 24"><path d="M10 14a4.5 4.5 0 0 0 6.4 0l3.2-3.2a4.5 4.5 0 0 0-6.4-6.4l-1.1 1.1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3.2 3.2a4.5 4.5 0 0 0 6.4 6.4l1.1-1.1"/></svg>
                </button>
            </div>
        </div>

        {{-- KANAN: info + komentar --}}
        <div class="col-lg-7">
            <div class = "kp-detail__box">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($karya->kategori as $kat)<span class="kp-tag">{{ $kat->jenis_kategori }}</span>@endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center gap-3">
                    <h1 class="kp-detail__title">{{ $karya->judul }}</h1>
                    @if ($karya->bisaDihapusOleh($akun))
                        <form method="POST" action="{{ route('karya.destroy', $karya) }}" class="m-0"
                            data-konfirmasi="Karya “{{ $karya->judul }}” akan dihapus permanen beserta like dan komentarnya." data-judul="Hapus karya?" data-ok="Ya, hapus">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                                <svg viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a1 1 0 001 1h8a1 1 0 001-1l1-12M9 7V4h6v3"/></svg>Delete
                            </button>
                        </form>
                    @endif
                </div>

                <p class="kp-detail__author">
                    By : <a href="{{ route('profil.lihat', $karya->id_akun) }}">{{ $karya->pemilik->name }}</a>
                    @if ($karya->kolaborator->isNotEmpty())
                        <span class="fs-6">· bersama
                            @foreach ($karya->kolaborator as $kolab)<a href="{{ route('profil.lihat', $kolab->id_akun) }}">{{ $kolab->name }}</a>{{ $loop->last ? '' : ', ' }}@endforeach
                        </span>
                    @endif
                </p>

                <p class="kp-detail__desc">{{ $karya->deskripsi }}</p>
                <p class="kp-detail__fine">Diunggah {{ $karya->tanggal_upload?->format('d/m/Y') }}</p>

                <h2 class="visually-hidden" id="komentar">Komentar</h2>
                <div class="kp-comments">
                    @forelse ($karya->komentar as $k)
                        <article class="kp-comment">
                            <div class="kp-comment__head">
                                <span class="kp-avatar {{ $k->akun->warna_avatar }}">
                                    @if ($k->akun->foto_url)<img src="{{ $k->akun->foto_url }}" alt="" onerror="this.remove()">@else{{ $k->akun->inisial }}@endif
                                </span>
                                <div class="kp-comment__meta">
                                    <strong>
                                        @if ($k->akun->isMahasiswa())
                                            <a href="{{ route('profil.lihat', $k->id_akun) }}" >{{ $k->akun->name }}</a>
                                        @else
                                            {{ $k->akun->name }}
                                        @endif
                                    </strong>
                                    <span>{{ $k->akun->label_level }} · {{ $k->tanggal_komentar?->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <p class="kp-comment__text">{{ $k->isi_komentar }}</p>
                            @if ($akun->isAdmin() || $k->id_akun === $akun->id_akun || $karya->id_akun === $akun->id_akun)
                                <form method="POST" action="{{ route('komentar.destroy', $k) }}" class="m-0"
                                    data-konfirmasi="Komentar ini akan dihapus." data-judul="Hapus komentar?" data-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="kp-comment__del" aria-label="Hapus komentar">×</button>
                                </form>
                            @endif
                        </article>
                    @empty
                        <p class="text-secondary">Belum ada komentar. Jadilah yang pertama!</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('komentar.store', $karya) }}" id="formKomentar"
                    class="collapse {{ $errors->has('isi_komentar') ? 'show' : '' }} mt-3">
                    @csrf
                    <div class="d-flex gap-2">
                        <label for="isi_komentar" class="visually-hidden">Tulis komentar</label>
                        <input type="text" id="isi_komentar" name="isi_komentar" maxlength="200" autocomplete="off"
                            class="form-control @error('isi_komentar') is-invalid @enderror" placeholder="Tulis komentar..." value="{{ old('isi_komentar') }}">
                        <button type="submit" class="btn btn-dark">Kirim</button>
                    </div>
                    @error('isi_komentar') <div class="form-text-error">{{ $message }}</div> @enderror
                </form>
            </div>
        </div>
    </section>

    @if ($karyaAuthor->isNotEmpty())
        <hr class="kp-divider">
        <h2 class="kp-section-title">Karya Lain dari Author</h2>
        <div class="row g-4">
            @foreach ($karyaAuthor as $k)
                <div class="col-6 col-lg-4">@include('partials.karya-card', ['karya' => $k, 'deskripsi' => false])</div>
            @endforeach
        </div>
    @endif

    @if ($karyaMahasiswa->isNotEmpty())
        <hr class="kp-divider">
        <h2 class="kp-section-title">Karya Lain Mahasiswa</h2>
        <div class="row g-4">
            @foreach ($karyaMahasiswa as $k)
                <div class="col-6 col-lg-4">@include('partials.karya-card', ['karya' => $k])</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
