@php($ukuran = $ukuran ?? 'md')
<span class="kp-avatar kp-avatar--{{ $ukuran }} {{ $akun->warna_avatar }}" @if ($akun->foto_url) data-ada-foto @endif>
    @if ($akun->foto_url)
        <img src="{{ $akun->foto_url }}" alt="Foto profil {{ $akun->name }}"
            onerror="this.parentElement.removeAttribute('data-ada-foto'); this.remove()">
    @endif
    <span class="kp-avatar__inisial">{{ $akun->inisial }}</span>
</span>