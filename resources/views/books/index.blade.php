@extends('layouts.admin')

@section('title', 'Kelola Data Buku Perpustakaan')
@section('page-heading', 'Dashboard')
@section('breadcrumb', 'Data Buku')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-0">Data Buku Perpustakaan</h2>
                <small class="text-muted">Kelola data buku (Create, Read, Update, Delete & Export PDF)</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('books.exportPdf') }}" class="btn btn-danger btn-sm fw-semibold">
                    Export PDF
                </a>
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm fw-semibold">
                    + Tambah Buku
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="booksDataTable" class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 5%;">No</th>
                            <th style="width: 12%;">ID Buku</th>
                            <th class="text-center" style="width: 10%;">Gambar</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th class="text-center" style="width: 11%;">Tahun Terbit</th>
                            <th class="text-center" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $index => $book)
                            <tr class="book-row">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $book->id_buku }}</td>
                                <td class="text-center">
                                    <img src="{{ $book->gambar_url }}" alt="{{ $book->judul_buku }}"
                                        style="width: 48px; height: 64px; object-fit: cover;" class="rounded border">
                                </td>
                                <td>{{ $book->judul_buku }}</td>
                                <td>{{ $book->penulis }}</td>
                                <td>{{ $book->penerbit }}</td>
                                <td class="text-center">{{ $book->tahun_terbit }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul_buku }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada data buku. Klik <strong>+ Tambah Buku</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection