@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h4 fw-semibold mb-1">Edit Kategori</h1>
        <p class="kp-page-sub mb-0">Ubah jenis kategori.</p>
    </div>

    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST"
          class="kp-settings-card" style="max-width: 560px">
        @method('PUT')
        @include('admin.kategori._form')
    </form>
</div>
@endsection