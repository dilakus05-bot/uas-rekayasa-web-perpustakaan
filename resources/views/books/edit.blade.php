<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="h5 fw-bold mb-0">Edit Data Buku: {{ $book->id_buku }}</h4>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan validasi:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="id_buku" class="form-label fw-semibold">ID Buku <span class="text-danger">*</span></label>
                                    <input type="text" name="id_buku" id="id_buku"
                                        class="form-control @error('id_buku') is-invalid @enderror"
                                        value="{{ old('id_buku', $book->id_buku) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit <span class="text-danger">*</span></label>
                                    <input type="number" name="tahun_terbit" id="tahun_terbit"
                                        class="form-control @error('tahun_terbit') is-invalid @enderror"
                                        value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                                        min="1000" max="{{ date('Y') + 1 }}" required>
                                </div>

                                <div class="col-12">
                                    <label for="judul_buku" class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                                    <input type="text" name="judul_buku" id="judul_buku"
                                        class="form-control @error('judul_buku') is-invalid @enderror"
                                        value="{{ old('judul_buku', $book->judul_buku) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="penulis" class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                                    <input type="text" name="penulis" id="penulis"
                                        class="form-control @error('penulis') is-invalid @enderror"
                                        value="{{ old('penulis', $book->penulis) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="penerbit" class="form-label fw-semibold">Penerbit <span class="text-danger">*</span></label>
                                    <input type="text" name="penerbit" id="penerbit"
                                        class="form-control @error('penerbit') is-invalid @enderror"
                                        value="{{ old('penerbit', $book->penerbit) }}" required>
                                </div>

                                <div class="col-12">
                                    <label for="gambar" class="form-label fw-semibold">Ganti Gambar Cover Buku</label>
                                    <div class="mb-2">
                                        <img src="{{ $book->gambar_url }}" alt="{{ $book->judul_buku }}"
                                            style="width: 72px; height: 96px; object-fit: cover;" class="rounded border">
                                    </div>
                                    <input type="file" name="gambar" id="gambar"
                                        class="form-control @error('gambar') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.webp">
                                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end gap-2">
                                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary fw-semibold">Perbarui Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>