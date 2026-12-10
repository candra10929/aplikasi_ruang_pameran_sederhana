{{-- Tombol suka. Param: $karya (butuh likes_count & disukai dari Karya::denganInfo), $besar (opsional: tampilkan jumlah) --}}
@php($disukai = (bool) ($karya->disukai ?? false))
<form method="POST" action="{{ route('karya.like', $karya) }}" class="kp-like-form" data-like data-karya="{{ $karya->id_karya }}">
    @csrf
    <button type="submit" class="kp-like {{ ($besar ?? false) ? 'kp-like--lg' : '' }} {{ $disukai ? 'is-on' : '' }}"
        aria-label="Suka" aria-pressed="{{ $disukai ? 'true' : 'false' }}">
        @include('partials.icon-like')
        @if ($besar ?? false)
            <span data-like-count>{{ \App\Support\Angka::ringkas((int) ($karya->likes_count ?? 0)) }}</span>
        @endif
    </button>
</form>
