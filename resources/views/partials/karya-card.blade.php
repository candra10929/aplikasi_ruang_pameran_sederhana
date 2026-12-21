{{-- Kartu karya yang dipakai Dashboard, Detail Karya, dan Profil. Param: $karya, $deskripsi (default true) --}}
@php
    $ikonPin = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="%s" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" x2="12" y1="17" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1v4.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg>';
@endphp
<article class="kp-card h-100 {{ ($pinInfo ?? false) ? 'position-relative' : '' }}">
    {{-- Penanda pin di sudut kiri atas thumbnail (hanya di halaman profil) --}}
    @if (($pinInfo ?? false) && $karya->is_pinned)
        <span class="position-absolute top-0 start-0 m-2 d-inline-flex align-items-center justify-content-center rounded-circle shadow-sm"
            style="width: 32px; height: 32px; z-index: 2; pointer-events: none; background: #0B3B8F; color: #FFFFFF;" title="Disematkan">
            {!! sprintf($ikonPin, 'currentColor') !!}
        </span>
    @endif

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

        {{-- Tombol pin untuk pemilik profil --}}
        @if ($bisaPin ?? false)
            <div class="d-flex justify-content-end mt-2">
                <form action="{{ route('karya.pin', $karya) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="btn btn-sm {{ $karya->is_pinned ? '' : 'btn-outline-kp' }}"
                        @if ($karya->is_pinned) style="background: #0B3B8F; border-color: #0B3B8F; color: #FFFFFF;" @endif
                        title="{{ $karya->is_pinned ? 'Lepas pin' : 'Pin karya ini' }}"
                        aria-label="{{ $karya->is_pinned ? 'Lepas pin' : 'Pin karya ini' }}">
                        {!! sprintf($ikonPin, $karya->is_pinned ? 'currentColor' : 'none') !!}
                    </button>
                </form>
            </div>
        @endif
    </div>
</article>