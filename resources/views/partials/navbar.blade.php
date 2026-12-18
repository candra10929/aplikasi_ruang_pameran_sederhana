{{--Tamu (belum login): tombol Masuk & Daftar selalu tampil (seperti desain tim).
    Sudah login: menu sesuai level, jadi hamburger di layar kecil. --}}
<header class="kp-navbar sticky-top">
    <nav class="navbar navbar-expand-md" aria-label="Navigasi utama">
        <div class="kp-container d-flex flex-wrap align-items-center justify-content-between">
            <a class="navbar-brand" href="{{ auth()->check() ? route('dashboard') : route('landing') }}" aria-label="KitaPamer - beranda">
                @include('partials.logo')
            </a>

            @guest
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-orange" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-blue" href="{{ route('register') }}">Daftar</a>
                </div>
            @else
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
                    <ul class="navbar-nav align-items-md-center gap-md-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.akun*') ? 'active' : '' }}" href="{{ route('admin.akun') }}">Akun</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.log*') ? 'active' : '' }}" href="{{ route('admin.log') }}">Log Aktivitas</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            @if (auth()->user()->isMahasiswa())
                                <a class="nav-link {{ request()->routeIs('profil*', 'pengaturan*') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a>
                            @else
                                <a class="nav-link {{ request()->routeIs('pengaturan*') ? 'active' : '' }}" href="{{ route('pengaturan') }}">Pengaturan</a>
                            @endif
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="m-0"
                                data-konfirmasi="Anda akan keluar dari KitaPamer." data-judul="Logout" data-ok="Ya, keluar">
                                @csrf
                                <button type="submit" class="btn btn-dark">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>
    </nav>
</header>
