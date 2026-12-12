
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman yang memerlukan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Kategori
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // CRUD Buku
    Route::resource('books', BookController::class)
        ->except(['show']);

    // CRUD Anggota
    Route::resource('members', MemberController::class)
        ->except(['show']);

    // Pengembalian Buku
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');

    // Transaksi Peminjaman
    Route::resource('borrowings', BorrowingController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
