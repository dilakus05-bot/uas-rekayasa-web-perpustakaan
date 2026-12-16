<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    /**
     * Halaman Beranda publik (terpisah dari Katalog dan Profil)
     */
    public function home()
    {
        $totalBooks = Book::count();
        $totalAuthors = Book::distinct('penulis')->count('penulis');
        $totalPublishers = Book::distinct('penerbit')->count('penerbit');
        $featuredBooks = Book::orderByDesc('created_at')->take(4)->get();

        return view('public.home', compact('totalBooks', 'totalAuthors', 'totalPublishers', 'featuredBooks'));
    }

    /**
     * Halaman Katalog buku publik (dapat diakses tanpa login)
     */
    public function catalog(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('id_buku', 'like', "%{$search}%")
                    ->orWhere('judul_buku', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $request->input('tahun'));
        }

        $books = $query->orderByDesc('created_at')->paginate(8)->withQueryString();
        $years = Book::select('tahun_terbit')->distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit');

        return view('public.catalog', compact('books', 'years'));
    }

    /**
     * Menampilkan daftar data buku di halaman admin
     */
    public function index()
    {
        $books = Book::orderByDesc('created_at')->get();

        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form tambah data buku
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Menyimpan data buku baru beserta validasi & upload gambar
     */
    public function store(Request $request)
    {
        $maxYear = (int) date('Y') + 1;

        $validated = $request->validate([
            'id_buku' => ['required', 'string', 'max:50', 'unique:books,id_buku'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', "max:{$maxYear}"],
        ], [
            'id_buku.required' => 'ID Buku wajib diisi.',
            'id_buku.unique' => 'ID Buku sudah digunakan, silakan masukkan ID lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'judul_buku.required' => 'Judul Buku wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun Terbit harus berupa angka tahun.',
            'tahun_terbit.min' => 'Tahun Terbit minimal 1000.',
            'tahun_terbit.max' => "Tahun Terbit maksimal {$maxYear}.",
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('books', 'public');
        }

        Book::create([
            'id_buku' => trim($validated['id_buku']),
            'gambar' => $gambarPath,
            'judul_buku' => $validated['judul_buku'],
            'penulis' => $validated['penulis'],
            'penerbit' => $validated['penerbit'],
            'tahun_terbit' => (int) $validated['tahun_terbit'],
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu buku
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Menampilkan form edit data buku
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Memperbarui data buku yang sudah ada
     */
    public function update(Request $request, Book $book)
    {
        $maxYear = (int) date('Y') + 1;

        $validated = $request->validate([
            'id_buku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('books', 'id_buku')->ignore($book->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', "max:{$maxYear}"],
        ], [
            'id_buku.required' => 'ID Buku wajib diisi.',
            'id_buku.unique' => 'ID Buku sudah digunakan oleh data lain.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'judul_buku.required' => 'Judul Buku wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun Terbit harus berupa angka tahun.',
            'tahun_terbit.min' => 'Tahun Terbit minimal 1000.',
            'tahun_terbit.max' => "Tahun Terbit maksimal {$maxYear}.",
        ]);

        $gambarPath = $book->gambar;

        if ($request->hasFile('gambar')) {
            if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
                Storage::disk('public')->delete($book->gambar);
            }
            $gambarPath = $request->file('gambar')->store('books', 'public');
        }

        $book->update([
            'id_buku' => trim($validated['id_buku']),
            'gambar' => $gambarPath,
            'judul_buku' => $validated['judul_buku'],
            'penulis' => $validated['penulis'],
            'penerbit' => $validated['penerbit'],
            'tahun_terbit' => (int) $validated['tahun_terbit'],
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus data buku dan file gambarnya
     */
    public function destroy(Book $book)
    {
        if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
            Storage::disk('public')->delete($book->gambar);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    /**
     * Mengekspor laporan data buku ke file PDF
     */
    public function exportPdf()
    {
        $books = Book::orderBy('id_buku')->get();

        $pdf = Pdf::loadView('books.pdf', compact('books'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-buku-perpustakaan.pdf');
    }
}