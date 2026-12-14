@extends('layouts.app')
@section('title', 'Kelola Akun')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 fw-semibold mb-1">Kelola Akun</h1>
            <p class="kp-page-sub mb-0">Kelola akun pengguna, mahasiswa, dan admin.</p>
        </div>

        <a href="{{ route('admin.akun.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Akun
        </a>
    </div>

    <form method="GET" action="{{ route('admin.akun') }}" class="kp-search mb-4" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-3.5-3.5" />
        </svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, username, atau level" aria-label="Cari akun">
    </form>

    @if ($q !== '')
    <p class="text-secondary mb-3">
        Hasil untuk “{{ $q }}” · <a href="{{ route('admin.akun') }}">Hapus pencarian</a>
    </p>
    @endif

    <div class="kp-table-card">
        <div class="table-responsive">
            <table class="table kp-table align-middle">
                <thead>
                    <tr>
                        <th class="col-check">No</th>
                        <th scope="col">Akun</th>
                        <th scope="col">Username</th>
                        <th scope="col">Level</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akuns as $akun)
                    <tr>
                        <td class="col-check">{{ $akuns->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="kp-account">
                                <span class="kp-avatar {{ $akun->warna_avatar }}">
                                    @if ($akun->foto_url)<img src="{{ $akun->foto_url }}" alt="">@else{{ $akun->inisial }}@endif
                                </span>
                                <div>
                                    <strong>{{ $akun->name }}</strong>
                                    <small>ID: {{ $akun->id_akun }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $akun->username }}</td>
                        <td>
                            <span class="kp-badge {{ $akun->isAdmin() ? 'kp-badge--admin' : '' }}">{{ $akun->label_level }}</span>
                        </td>
                        <td>
                            <div class="kp-actions">
                                <a href="{{ route('profil.lihat', $akun) }}" class="kp-icon-btn" aria-label="Lihat">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                <a href="{{ route('admin.akun.edit', $akun) }}" class="kp-icon-btn" aria-label="Edit">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4" />
                                    </svg>
                                </a>
                                @unless ($akun->is(auth()->user()))
                                <form action="{{ route('admin.akun.destroy', $akun) }}" method="POST" class="m-0"
                                    data-nama="{{ $akun->name }}"
                                    onsubmit="return confirm('Hapus akun ' + this.dataset.nama + '?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="kp-icon-btn danger" aria-label="Hapus">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a1 1 0 001 1h8a1 1 0 001-1l1-12M9 7V4h6v3" />
                                        </svg>
                                    </button>
                                </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-5">
                            @if ($q !== '')
                            Tidak ada akun yang cocok dengan “{{ $q }}”.
                            @else
                            Belum ada akun.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kp-table-foot">
            <span>
                @if ($akuns->total() > 0)
                Menampilkan {{ $akuns->firstItem() }}–{{ $akuns->lastItem() }} dari {{ $akuns->total() }} akun
                @else
                Menampilkan 0 akun
                @endif
            </span>
            @include('partials.pagination', ['paginator' => $akuns])
        </div>
    </div>
</div>
@endsection