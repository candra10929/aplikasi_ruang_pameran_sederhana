{{--
    LANDING PAGE (desain tim, versi Blade).
    - Memakai layout & partial yang sama dengan halaman lain: navbar, footer, CSS, JS.
    - Data dinamis dari LandingController: $galeri (3 karya terpopuler) dan $apresiasi (komentar terbaru).
      Kalau database masih kosong, tampil contoh dari desain.
    - Semua kelas khusus halaman ini diawali "lp-" dan gayanya ada di public/css/kitapamer.css (bagian 6).
    - Gambar ada di public/images/landing/ (lihat public/images/README.txt).
--}}
@extends('layouts.app')

@section('title', 'Aplikasi Pameran Sederhana')
@section('body-class', 'page-landing')

@section('content')
<div class="kp-container lp">

    {{-- HERO --}}
    <section class="lp-hero">
        <h1>Aplikasi Pameran Sederhana</h1>
        <p>Satu tempat sederhana untuk memamerkan karya terbaikmu. Tampilkan dan ceritakan karyamu dengan cara yang rapi,
            menarik, dan mudah dibagikan kepada siapa saja.</p>
        <img class="lp-hero__img" src="{{ asset('images/landing/hero.jpg') }}" alt="Foto utama" onerror="this.style.visibility='hidden'">
    </section>

    {{-- PAMERKAN KARYAMU --}}
    <section class="lp-section">
        <h2>Pamerkan karyamu</h2>
        <div class="lp-grid lp-grid--3">
            <article class="lp-card">
                <img src="{{ asset('images/landing/pamer-1.jpg') }}" alt="Poster" onerror="this.style.visibility='hidden'">
                <h3>Poster</h3>
                <p>Tampilkan desain poster terbaikmu dengan layout yang bersih dan profesional.</p>
            </article>
            <article class="lp-card">
                <img src="{{ asset('images/landing/pamer-2.jpg') }}" alt="Ilustrasi" onerror="this.style.visibility='hidden'">
                <h3>Ilustrasi</h3>
                <p>Unggah ilustrasimu dan biarkan orang lain menikmati setiap detailnya.</p>
            </article>
            <article class="lp-card">
                <img src="{{ asset('images/landing/pamer-3.jpg') }}" alt="UI/UX" onerror="this.style.visibility='hidden'">
                <h3>UI/UX</h3>
                <p>Bagikan rancangan antarmuka dan alur desain yang sudah kamu buat.</p>
            </article>
        </div>
    </section>

    {{-- KARYA TERPOPULER: 3 karya dengan like terbanyak dari database ($galeri). Kalau belum ada karya, tampil contoh. --}}
    <section class="lp-section">
        <h2>Karya Terpopuler</h2>
        <div class="lp-gallery">
            @forelse ($galeri as $karya)
                <article class="lp-gallery__item">
                    <a href="{{ route('login') }}" class="kp-thumb lp-gallery__thumb" aria-label="{{ $karya->judul }}">
                        @if ($karya->url_gambar)
                            <img src="{{ $karya->url_gambar }}" alt="{{ $karya->judul }}" loading="lazy" onerror="this.remove()">
                        @endif
                    </a>
                    <div class="lp-gallery__meta">
                        <h3>{{ \Illuminate\Support\Str::limit($karya->judul, 22) }}</h3>
                        <a href="{{ route('login') }}" class="lp-gallery__like" aria-label="Masuk untuk menyukai">♡</a>
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit($karya->deskripsi, 40) }}</p>
                </article>
            @empty
                @foreach (['Echoes of Lights', 'Among the Flowers', 'A Moment in Focus'] as $judul)
                    <article class="lp-gallery__item">
                        <div class="kp-thumb lp-gallery__thumb">
                            <img src="{{ asset('images/landing/galeri.jpg') }}" alt="{{ $judul }}" onerror="this.remove()">
                        </div>
                        <div class="lp-gallery__meta">
                            <h3>{{ $judul }}</h3>
                            <a href="{{ route('login') }}" class="lp-gallery__like" aria-label="Masuk untuk menyukai">♡</a>
                        </div>
                        <p>Tampilkan karya favoritmu di sini.</p>
                    </article>
                @endforeach
            @endforelse
        </div>
    </section>

    {{-- PORTOFOLIO --}}
    <section class="lp-section">
        <h2>Tampilkan Portofolio Anda</h2>
        <div class="lp-grid lp-grid--2">
            <article class="lp-card">
                <img src="{{ asset('images/landing/portofolio-1.jpg') }}" alt="Portofolio Girlie" onerror="this.style.visibility='hidden'">
                <h3>Girlie</h3>
                <p>Kumpulan karya dan proyek yang menunjukkan kemampuanmu.</p>
            </article>
            <article class="lp-card">
                <img src="{{ asset('images/landing/portofolio-2.jpg') }}" alt="Portofolio Princess" onerror="this.style.visibility='hidden'">
                <h3>Princess</h3>
                <p>Susun portofolio dengan tampilan yang segar dan menarik.</p>
            </article>
        </div>
    </section>

    {{-- APRESIASI: 3 komentar terbaru dari database ($apresiasi). Kalau belum ada, tampil contoh. --}}
    <section class="lp-section">
        <h2>Apresiasi</h2>
        <div class="lp-grid lp-grid--3">
            @forelse ($apresiasi as $komentar)
                <article class="lp-testi">
                    <h3>{{ \Illuminate\Support\Str::limit($komentar->isi_komentar, 80) }}</h3>
                    <div class="lp-testi__user">
                        @if ($komentar->akun->foto_url)
                            <img src="{{ $komentar->akun->foto_url }}" alt="" onerror="this.remove()">
                        @else
                            <span class="lp-testi__initial {{ $komentar->akun->warna_avatar }}" aria-hidden="true">{{ $komentar->akun->inisial }}</span>
                        @endif
                        <div>
                            <strong>{{ $komentar->akun->name }}</strong>
                            {{-- mahasiswa: tampil program studi; selain itu: Pengguna / Admin --}}
                            <span>{{ $komentar->akun->program_studi ?: $komentar->akun->label_level }}</span>
                        </div>
                    </div>
                </article>
            @empty
                @foreach ([['Wow keren banget sih ini', 'Candra Winata', 'TRPL'], ['Ini sih gila!! tetap konsisten bung', 'Farras Radithya', 'TRPL'], ['Sebuah Mahakarya', 'Zakky Mubarraq', 'Dosen']] as [$isi, $nama, $keterangan])
                    <article class="lp-testi">
                        <h3>{{ $isi }}</h3>
                        <div class="lp-testi__user">
                            <img src="{{ asset('images/landing/portofolio-1.jpg') }}" alt="" onerror="this.style.visibility='hidden'">
                            <div>
                                <strong>{{ $nama }}</strong>
                                <span>{{ $keterangan }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>
    </section>

</div>
@endsection