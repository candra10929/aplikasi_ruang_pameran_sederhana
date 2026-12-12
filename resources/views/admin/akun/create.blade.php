@extends('layouts.app')
@section('title', 'Tambah Kategori')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h4 fw-semibold mb-1">Tambah Kategori</h1>
        <p class="kp-page-sub mb-0">Isi jenis kategori baru.</p>
    </div>

    <form action="{{ route('admin.kategori.store') }}" method="POST"
          class="kp-settings-card" style="max-width: 560px">
        @include('admin.kategori._form')
    </form>
</div>
@endsection