@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="kp-container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 fw-semibold mb-1">Aktivitas Admin</h1>
            <p class="kp-page-sub mb-0">Lihat riwayat aktivitas pengguna, mulai dari like, komentar, hingga upload karya baru.</p>
        </div>

        {{-- href-nya diperbarui oleh skrip di bawah: kalau ada baris dicentang, hanya itu yang diekspor --}}
        <a id="btn-export" class="btn btn-outline-kp d-inline-flex align-items-center gap-2"
            href="{{ route('admin.log.export', array_filter(['q' => $q])) }}"
            data-href="{{ route('admin.log.export', array_filter(['q' => $q])) }}"
            title="Unduh CSV (hasil pencarian, atau baris yang dicentang)">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
            <span id="export-label">Export</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.log') }}" class="kp-search mb-4" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari aktivitas berdasarkan judul, kategori, atau tanggal" aria-label="Cari aktivitas">
    </form>

    @if ($q !== '')
        <p class="text-secondary mb-3">
            Hasil untuk “{{ $q }}” · <a href="{{ route('admin.log') }}">Hapus pencarian</a>
        </p>
    @endif

    <div class="kp-table-card">
        <div class="table-responsive">
            <table class="table kp-table align-middle">
                <thead>
                    <tr>
                        <th class="col-check"><input type="checkbox" id="cek-semua" class="form-check-input" aria-label="Pilih semua"></th>
                        <th scope="col">Aktivitas</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php($akun = $log->akun)
                        <tr>
                            <td class="col-check">
                                <input type="checkbox" class="form-check-input cek-baris" value="{{ $log->id_log }}" aria-label="Pilih aktivitas {{ $log->id_log }}">
                            </td>
                            <td>
                                <div class="kp-account">
                                    @if ($akun)
                                        <span class="kp-avatar {{ $akun->warna_avatar }}">
                                            @if ($akun->foto_url)<img src="{{ $akun->foto_url }}" alt="">@else{{ $akun->inisial }}@endif
                                        </span>
                                        <div>
                                            <strong>{{ $akun->name }}</strong>
                                            <small>{{ $akun->label_level }}</small>
                                        </div>
                                    @else
                                        <span class="kp-avatar">?</span>
                                        <div>
                                            <strong>Akun dihapus</strong>
                                            <small>-</small>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td><span class="kp-badge {{ $log->badge_class }}">{{ $log->aksi }}</span></td>
                            <td>
                                <p class="kp-act">{{ $log->keterangan ?? '-' }}</p>
                                <p class="kp-time">{{ $log->waktu_label }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-5">
                                @if ($q !== '')
                                    Tidak ada aktivitas yang cocok dengan “{{ $q }}”.
                                @else
                                    Belum ada aktivitas.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kp-table-foot">
            <span>
                @if ($logs->total() > 0)
                    Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }} aktivitas
                @else
                    Menampilkan 0 aktivitas
                @endif
            </span>
            @include('partials.pagination', ['paginator' => $logs])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var tombol = document.getElementById('btn-export');
    var label = document.getElementById('export-label');
    var semua = document.getElementById('cek-semua');
    var baris = [].slice.call(document.querySelectorAll('.cek-baris'));
    if (!tombol) return;

    function segarkan() {
        var url = new URL(tombol.getAttribute('data-href'), window.location.href);
        var ids = baris.filter(function (c) { return c.checked; }).map(function (c) { return c.value; });

        ids.forEach(function (id) { url.searchParams.append('ids[]', id); });
        tombol.href = url.toString();
        label.textContent = ids.length ? 'Export (' + ids.length + ')' : 'Export';

        if (semua) {
            semua.checked = ids.length > 0 && ids.length === baris.length;
            semua.indeterminate = ids.length > 0 && ids.length < baris.length;
        }
    }

    baris.forEach(function (c) { c.addEventListener('change', segarkan); });
    if (semua) {
        semua.addEventListener('change', function () {
            baris.forEach(function (c) { c.checked = semua.checked; });
            segarkan();
        });
    }
    segarkan();
})();
</script>
@endpush
