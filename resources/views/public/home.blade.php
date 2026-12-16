<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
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

    <header class="bg-white border-bottom py-5 mb-4">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">Halaman Beranda</span>
                    <h1 class="display-6 fw-bold mb-2">Selamat Datang di Perpustakaan Digital</h1>
                    <p class="text-muted mb-3">
                        Portal informasi koleksi buku perpustakaan untuk melihat ringkasan koleksi, menelusuri katalog buku, dan mengecek profil layanan maupun akun pengguna.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('catalog') }}" class="btn btn-primary fw-semibold">Buka Katalog Buku</a>
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">Buka Halaman Profil</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="fs-4 fw-bold text-primary">{{ $totalBooks }}</div>
                                <div class="small text-muted">Buku</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="fs-4 fw-bold text-success">{{ $totalAuthors }}</div>
                                <div class="small text-muted">Penulis</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="fs-4 fw-bold text-dark">{{ $totalPublishers }}</div>
                                <div class="small text-muted">Penerbit</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container flex-grow-1 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Koleksi Terbaru</h2>
            <a href="{{ route('catalog') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Katalog →</a>
        </div>

        <div class="row g-4">
            @forelse ($featuredBooks as $book)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="bg-light d-flex align-items-center justify-content-center p-2 border-bottom" style="height: 240px;">
                            <img src="{{ $book->gambar_url }}" alt="{{ $book->judul_buku }}"
                                class="img-fluid rounded" style="max-height: 100%; width: auto; object-fit: contain;">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-info text-dark align-self-start mb-2">{{ $book->tahun_terbit }}</span>
                            <h5 class="card-title fs-6 fw-bold">{{ $book->judul_buku }}</h5>
                            <p class="card-text text-muted small mb-0 mt-auto">{{ $book->penulis }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Belum ada data buku.</div>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-dark text-white-50 py-3 mt-auto">
        <div class="container text-center small">
            Aplikasi Data Buku Perpustakaan — Laravel
        </div>
    </footer>
</body>
</html>