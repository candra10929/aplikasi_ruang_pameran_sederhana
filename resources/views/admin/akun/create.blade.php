@extends('layouts.app')
@section('title', 'Tambah Akun')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h4 fw-semibold mb-1">Tambah Akun</h1>
        <p class="kp-page-sub mb-0">Isi data akun baru.</p>
    </div>

    <form action="{{ route('admin.akun.store') }}" method="POST" enctype="multipart/form-data"
          class="kp-settings-card" style="max-width: 560px">
        @include('admin.akun._form')
    </form>
</div>
@endsection