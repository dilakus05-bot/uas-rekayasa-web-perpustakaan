<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku Perpustakaan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #212529;
        }
        .header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #212529;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #f1f3f5;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .cover-img {
            width: 45px;
            height: 60px;
            object-fit: cover;
        }
        .footer {
            margin-top: 14px;
            font-size: 10px;
            color: #666;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA BUKU PERPUSTAKAAN</h2>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 12%;">ID Buku</th>
                <th class="text-center" style="width: 10%;">Gambar</th>
                <th style="width: 28%;">Judul Buku</th>
                <th style="width: 18%;">Penulis</th>
                <th style="width: 17%;">Penerbit</th>
                <th class="text-center" style="width: 10%;">Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $index => $book)
                @php
                    $imgPath = $book->gambar ? public_path('storage/' . $book->gambar) : null;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $book->id_buku }}</td>
                    <td class="text-center">
                        @if ($imgPath && file_exists($imgPath))
                            <img src="{{ $imgPath }}" alt="{{ $book->judul_buku }}" class="cover-img">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $book->judul_buku }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->penerbit }}</td>
                    <td class="text-center">{{ $book->tahun_terbit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $books->count() }} Buku
    </div>
</body>
</html>