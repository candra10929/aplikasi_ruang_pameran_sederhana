@extends('layouts.app')
@section('title', 'Pengaturan Akun')

@section('content')
@php
    // Ikon mata (lihat/sembunyikan password), dipakai ulang di tiga kolom password
    $mata = '<svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>'
          . '<svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.7 10.7 0 0112 5c6.4 0 10 7 10 7a17 17 0 01-3.2 4.1M6.6 6.6A17 17 0 002 12s3.6 7 10 7a10.5 10.5 0 004.4-.9M9.9 9.9a3 3 0 004.2 4.2"/></svg>';
@endphp

<div class="kp-container py-4 py-md-5">
    <h1 class="kp-page-title mb-2">Pengaturan Akun</h1>
    <p class="kp-page-sub mb-4">Ubah nama, nama pengguna, dan deskripsi akun Anda. Kata sandi hanya perlu diisi kalau ingin menggantinya.</p>

    <form method="POST" action="{{ route('pengaturan.update') }}" class="kp-settings-card" novalidate>
        @csrf
        @method('PUT')

        {{-- Nama (kolom name) --}}
        <div class="mb-3">
            <label class="form-label" for="name">Nama</label>
            <div class="kp-input-icon @error('name') is-invalid @enderror">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0116 0"/></svg></span>
                <input type="text" id="name" name="name" value="{{ old('name', $akun->name) }}"
                    maxlength="100" autocomplete="name" required>
            </div>
            @error('name')<p class="form-text-error">{{ $message }}</p>@enderror
        </div>

        {{-- Nama Pengguna (kolom username) --}}
        <div class="mb-3">
            <label class="form-label" for="username">Nama Pengguna</label>
            <div class="kp-input-icon @error('username') is-invalid @enderror">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12a8 8 0 10-2.3 5.7M20 5v5h-5"/></svg></span>
                <input type="text" id="username" name="username" value="{{ old('username', $akun->username) }}"
                    maxlength="30" autocomplete="username" required>
            </div>
            @error('username')<p class="form-text-error">{{ $message }}</p>@enderror
        </div>

        {{-- Deskripsi (kolom bio) --}}
        <div class="mb-3">
            <label class="form-label" for="bio">Deskripsi</label>
            <div class="kp-input-icon kp-input-icon--area @error('bio') is-invalid @enderror">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span>
                <textarea id="bio" name="bio" rows="3" maxlength="200"
                    placeholder="Ceritakan sedikit tentang diri Anda (maks. 200 karakter)">{{ old('bio', $akun->bio) }}</textarea>
            </div>
            @error('bio')<p class="form-text-error">{{ $message }}</p>@enderror
        </div>

        <hr class="my-4">
        <h2 class="h6 mb-1">Ganti Kata Sandi (opsional)</h2>
        <p class="kp-page-sub small mb-3">Kosongkan bagian ini kalau tidak ingin mengganti kata sandi.</p>

        {{-- Kata Sandi saat ini --}}
        <div class="mb-3">
            <label class="form-label" for="password_lama">Kata Sandi saat ini</label>
            <div class="kp-input-icon @error('password_lama') is-invalid @enderror">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg></span>
                <input type="password" id="password_lama" name="password_lama" autocomplete="current-password"
                    placeholder="Diisi hanya jika mengganti kata sandi">
                <button type="button" class="kp-eye" data-target="password_lama" aria-label="Lihat kata sandi">{!! $mata !!}</button>
            </div>
            @error('password_lama')<p class="form-text-error">{{ $message }}</p>@enderror
        </div>

        {{-- Kata Sandi Baru --}}
        <div class="mb-3">
            <label class="form-label" for="password_baru">Kata Sandi Baru</label>
            <div class="kp-input-icon @error('password_baru') is-invalid @enderror">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg></span>
                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password"
                    maxlength="20" placeholder="Kosongkan jika tidak ingin mengganti">
                <button type="button" class="kp-eye" data-target="password_baru" aria-label="Lihat kata sandi">{!! $mata !!}</button>
            </div>
            @error('password_baru')<p class="form-text-error">{{ $message }}</p>@enderror
        </div>

        {{-- Konfirmasi Kata Sandi Baru --}}
        <div class="mb-4">
            <label class="form-label" for="password_baru_confirmation">Konfirmasi Kata Sandi Baru</label>
            <div class="kp-input-icon">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12a8 8 0 10-2.3 5.7M20 5v5h-5"/></svg></span>
                <input type="password" id="password_baru_confirmation" name="password_baru_confirmation"
                    autocomplete="new-password" maxlength="20">
                <button type="button" class="kp-eye" data-target="password_baru_confirmation" aria-label="Lihat kata sandi">{!! $mata !!}</button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <p class="kp-page-sub small mb-0">Pastikan password baru kuat dan berbeda dari password lama.</p>
            <button type="submit" class="btn btn-primary px-4 py-2">Konfirmasi</button>
        </div>
    </form>
</div>
@endsection