<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan Digital</title>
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
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h1 class="h4 fw-bold mb-1">Katalog Data Buku Perpustakaan</h1>
                <p class="text-muted small mb-3">Cari berdasarkan ID buku, judul buku, penulis, penerbit, atau filter tahun terbit.</p>

                <form action="{{ route('catalog') }}" method="GET" class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="search" class="form-control"
                            value="{{ request('search') }}" placeholder="Cari ID buku, judul buku, penulis, atau penerbit...">
                    </div>
                    <div class="col-md-3">
                        <select name="tahun" class="form-select">
                            <option value="">Semua Tahun Terbit</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ (string) request('tahun') === (string) $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100">Cari</button>
                        @if (request('search') || request('tahun'))
                            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($books as $book)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="bg-light d-flex align-items-center justify-content-center p-2 border-bottom" style="height: 280px;">
                            <img src="{{ $book->gambar_url }}" alt="{{ $book->judul_buku }}"
                                class="img-fluid rounded" style="max-height: 100%; width: auto; object-fit: contain;">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-secondary">{{ $book->id_buku }}</span>
                                <span class="badge bg-info text-dark">{{ $book->tahun_terbit }}</span>
                            </div>
                            <h5 class="card-title fs-6 fw-bold">{{ $book->judul_buku }}</h5>
                            <p class="card-text text-muted small mb-1"><strong>Penulis:</strong> {{ $book->penulis }}</p>
                            <p class="card-text text-muted small mb-0 mt-auto"><strong>Penerbit:</strong> {{ $book->penerbit }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center mb-0">
                        Data buku tidak ditemukan.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $books->links() }}
        </div>
    </main>

    <footer class="bg-dark text-white-50 py-3 mt-auto">
        <div class="container text-center small">
            Aplikasi Data Buku Perpustakaan — Laravel
        </div>
    </footer>
</body>
</html>