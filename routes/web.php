<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard akan otomatis mengarahkan sesuai role user
Route::get('/dashboard', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin' 
            ? redirect('/admin/books') 
            : redirect('/books');
    }
    return redirect('/login');
})->middleware(['auth', 'verified'])->name('dashboard');

// Group middleware untuk rute yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute khusus admin untuk mengelola buku (CRUD)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', BookController::class);
});

// Rute untuk menampilkan daftar buku bagi user (tanpa login)
Route::get('/books', [BookController::class, 'index'])->name('books.index');

require __DIR__.'/auth.php';
