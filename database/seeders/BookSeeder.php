<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'id_buku' => 'BK-001',
                'gambar' => 'images/buku-01.jpeg',
                'judul_buku' => 'Rekayasa Web Modern dengan Laravel',
                'penulis' => 'Rizky Pratama',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2025,
            ],
            [
                'id_buku' => 'BK-002',
                'gambar' => 'images/buku-02.jpeg',
                'judul_buku' => 'Sistem Informasi & Basis Data',
                'penulis' => 'Nadia Kusuma',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2024,
            ],
            [
                'id_buku' => 'BK-003',
                'gambar' => 'images/buku-03.jpeg',
                'judul_buku' => 'Struktur Data dan Algoritma Terapan',
                'penulis' => 'Budi Santoso',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2023,
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['id_buku' => $book['id_buku']],
                $book
            );
        }
    }
}