<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'id_buku',
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
        ];
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            $cleanPath = ltrim($this->gambar, '/');

            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }

            if (file_exists(public_path('images/' . basename($cleanPath)))) {
                return asset('images/' . basename($cleanPath));
            }

            if (Storage::disk('public')->exists($cleanPath)) {
                return asset('storage/' . $cleanPath);
            }
        }

        return 'https://placehold.co/300x400/e9ecef/495057?text=No+Cover';
    }
}