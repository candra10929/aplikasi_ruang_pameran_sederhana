@extends('layouts.app')
@section('title', 'Edit Akun')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h4 fw-semibold mb-1">Edit Akun</h1>
        <p class="kp-page-sub mb-0">Ubah data akun {{ $akun->name }}.</p>
    </div>

    <form action="{{ route('admin.akun.update', $akun) }}" method="POST" enctype="multipart/form-data"
          class="kp-settings-card" style="max-width: 560px">
        @method('PUT')
        @include('admin.akun._form')
    </form>
</div>
@endsection