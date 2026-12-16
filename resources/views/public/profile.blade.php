<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Perpustakaan Digital</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile') ? 'active fw-semibold' : '' }}" href="{{ route('profile') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog') ? 'active fw-semibold' : '' }}" href="{{ route('catalog') }}">Katalog Buku</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('books.index') }}" class="btn btn-warning btn-sm fw-semibold ms-lg-2">Kelola Data</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm fw-semibold ms-lg-2">Login Admin</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 mb-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h1 class="h5 fw-bold mb-0">Profil Perpustakaan</h1>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Perpustakaan Digital menyediakan layanan pendataan dan penelusuran koleksi buku perpustakaan secara terstruktur, mencakup ID buku, cover, judul buku, penulis, penerbit, dan tahun terbit.
                        </p>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 35%;">Nama Layanan</th>
                                <td>: Perpustakaan Digital</td>
                            </tr>
                            <tr>
                                <th>Jam Layanan</th>
                                <td>: Senin – Jumat, 08.00 – 16.00 WIB</td>
                            </tr>
                            <tr>
                                <th>Total Koleksi Buku</th>
                                <td>: <span class="badge bg-primary">{{ $totalBooks }} Buku</span></td>
                            </tr>
                            <tr>
                                <th>Kontak / Email</th>
                                <td>: perpustakaan@example.local</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0">Profil Akun Pengguna</h2>
                    </div>
                    <div class="card-body">
                        @auth
                            <p class="text-muted small">Anda sedang login ke sistem pengelolaan data:</p>
                            <table class="table table-borderless mb-3">
                                <tr>
                                    <th style="width: 35%;">Nama</th>
                                    <td>: {{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Username</th>
                                    <td>: <code>{{ $user->username }}</code></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: <span class="badge bg-success">Terautentikasi</span></td>
                                </tr>
                            </table>
                            <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm fw-semibold">Buka Halaman Kelola Data</a>
                        @else
                            <p class="text-muted">
                                Anda saat ini mengakses halaman sebagai pengunjung publik. Silakan login menggunakan akun pustakawan/admin untuk mengelola data buku dan mengunduh laporan PDF.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm fw-semibold">Login Sekarang</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white-50 py-3 mt-auto">
        <div class="container text-center small">
            Aplikasi Data Buku Perpustakaan — Laravel
        </div>
    </footer>
</body>
</html>