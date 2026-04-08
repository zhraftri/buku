<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') return redirect()->route('admin.dashboard');
        return redirect()->route('student.home');
    }
    return view('landing');
})->name('landing');

Route::get('/login', function () {
    return redirect()->route('landing');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::middleware('siswa')->group(function () {
        Route::get('/siswa/home', [StudentController::class, 'home'])->name('student.home');
        Route::get('/siswa/katalog', [StudentController::class, 'katalog'])->name('student.katalog');
        Route::get('/siswa/buku/{slug}', [StudentController::class, 'show'])->name('book.show');
        Route::get('/siswa/pinjam', [LoanController::class, 'create'])->name('student.borrow');
        Route::get('/siswa/pinjaman', [LoanController::class, 'index'])->name('student.loans');
        Route::post('/siswa/pinjaman/{book}', [LoanController::class, 'store'])->name('student.loans.store');
        Route::post('/siswa/pinjaman/{loan}/return', [LoanController::class, 'returnLoan'])->name('student.loans.return');
    });

    Route::prefix('admin')->middleware(\App\Http\Middleware\AdminMiddleware::class)->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('books', AdminBookController::class);
        Route::resource('students', AdminStudentController::class);
        Route::resource('categories', AdminCategoryController::class);
    });
});
