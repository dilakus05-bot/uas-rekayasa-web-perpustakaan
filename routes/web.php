<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Halaman publik terpisah (dapat diakses tanpa login)
Route::get('/', [BukuController::class, 'home'])->name('home');
Route::get('/katalog', [BukuController::class, 'catalog'])->name('catalog');
Route::get('/profil', function () {
    return view('public.profile', [
        'totalBooks' => \App\Models\Book::count(),
        'user' => auth()->user(),
    ]);
})->name('profile');

// Autentikasi username & password
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman pengelolaan data (hanya setelah login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/books/export-pdf', [BukuController::class, 'exportPdf'])->name('books.exportPdf');
    Route::resource('books', BukuController::class);
});

// Route sementara untuk migrasi & seeding di Wasmer (hapus setelah selesai)
Route::get('/run-migrate-uas-9981', function () {
    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    return '<pre>' . Artisan::output() . '</pre>';
});