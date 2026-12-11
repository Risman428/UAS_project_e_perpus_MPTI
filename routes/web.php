<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Head;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // File PDF hanya bisa dibuka pengguna yang sudah login.
    Route::get('/karya/{item}/baca', [Admin\RepositoryController::class, 'file'])->name('repository.file');

    Route::prefix('mahasiswa')->name('student.')->middleware('role:mahasiswa')->group(function () {
        Route::get('/dashboard', Student\DashboardController::class)->name('dashboard');
        Route::get('/katalog', [Student\BookController::class, 'index'])->name('books.index');
        Route::get('/katalog/{book}', [Student\BookController::class, 'show'])->name('books.show');
        Route::get('/karya/{item}', fn (\App\Models\RepositoryItem $item) => view('student.work', compact('item')))->name('repository.show');
        Route::get('/riwayat', [Student\LoanController::class, 'index'])->name('loans.index');
        Route::post('/pinjam', [Student\LoanController::class, 'store'])->name('loans.store');
        Route::get('/denda', Student\FineController::class)->name('fines.index');
        Route::view('/profil', 'student.profile')->name('profile');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::resource('karya', Admin\RepositoryController::class)->names('repository')->parameters(['karya' => 'item'])->except('show');
        Route::get('/laporan', ReportController::class)->name('reports.index');
        Route::resource('buku', Admin\BookController::class)->names('books')->parameters(['buku' => 'book'])->except('show');
        Route::resource('kategori', Admin\CategoryController::class)->names('categories')->parameters(['kategori' => 'category'])->only(['index', 'store', 'update', 'destroy']);
        Route::resource('anggota', Admin\MemberController::class)->names('members')->parameters(['anggota' => 'member'])->except('destroy');
        Route::patch('/anggota/{member}/status', [Admin\MemberController::class, 'toggle'])->name('members.toggle');
        Route::get('/profil', [Admin\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [Admin\ProfileController::class, 'password'])->name('profile.password');
        Route::get('/peminjaman', [Admin\LoanController::class, 'index'])->name('loans.index');
        Route::patch('/peminjaman/{loan}/setujui', [Admin\LoanController::class, 'approve'])->name('loans.approve');
        Route::patch('/peminjaman/{loan}/tolak', [Admin\LoanController::class, 'reject'])->name('loans.reject');
        Route::get('/pengembalian', [Admin\ReturnController::class, 'index'])->name('returns.index');
        Route::patch('/pengembalian/{detail}', [Admin\ReturnController::class, 'store'])->name('returns.store');
        Route::get('/denda', [Admin\FineController::class, 'index'])->name('fines.index');
        Route::patch('/denda/{fine}/lunas', [Admin\FineController::class, 'pay'])->name('fines.pay');
    });

    // Kepala Perpustakaan hanya punya route GET (pemantauan).
    Route::prefix('kepala')->name('head.')->middleware('role:kepala')->group(function () {
        Route::get('/dashboard', Head\DashboardController::class)->name('dashboard');
        Route::get('/laporan', ReportController::class)->name('reports.index');
    });
});

// Halaman contoh komponen, hanya aktif di komputer lokal.
if (app()->environment('local')) {
    Route::view('/komponen', 'components-preview')->middleware('auth');
}
