{{-- Kartu karya yang dipakai Dashboard, Detail Karya, dan Profil. Param: $karya, $deskripsi (default true) --}}
<article class="kp-card h-100">
    <a href="{{ route('karya.show', $karya) }}" class="kp-thumb" aria-label="Lihat {{ $karya->judul }}">
        @if ($karya->url_gambar)
            <img src="{{ $karya->url_gambar }}" alt="{{ $karya->judul }}" loading="lazy" onerror="this.remove()">
        @endif
        @if ($karya->is_video)
            <span class="kp-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
        @endif
    </a>
    <div class="kp-card__body">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <h3 class="kp-card__title"><a href="{{ route('karya.show', $karya) }}">{{ $karya->judul }}</a></h3>
            @include('partials.like-btn', ['karya' => $karya])
        </div>
        <p class="kp-card__author"><a href="{{ route('profil.lihat', $karya->id_akun) }}">{{ $karya->pemilik->name ?? '-' }}</a></p>
        @if ($deskripsi ?? true)
            <p class="kp-card__desc">{{ \Illuminate\Support\Str::limit($karya->deskripsi, 90) }}</p>
        @endif
    </div>
</article>
