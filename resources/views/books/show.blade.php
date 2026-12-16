<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - {{ $book->judul_buku }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="h5 fw-bold mb-0">Detail Data Buku</h4>
                        <div class="d-flex gap-2">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4 text-center">
                                <img src="{{ $book->gambar_url }}" alt="{{ $book->judul_buku }}"
                                    class="img-fluid rounded border shadow-sm" style="max-height: 280px; object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th style="width: 35%;">ID Buku</th>
                                        <td>: <span class="badge bg-secondary">{{ $book->id_buku }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Judul Buku</th>
                                        <td>: <strong>{{ $book->judul_buku }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Penulis</th>
                                        <td>: {{ $book->penulis }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penerbit</th>
                                        <td>: {{ $book->penerbit }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Terbit</th>
                                        <td>: {{ $book->tahun_terbit }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>