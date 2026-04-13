<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;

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
        Route::get('/siswa/pinjaman', [LoanController::class, 'index'])->name('student.loans');
        Route::post('/siswa/pinjaman/{book}', [LoanController::class, 'store'])->name('student.loans.store');
        Route::get('/siswa/pinjaman/{book}/checkout', [LoanController::class, 'checkout'])->name('student.loans.checkout');
        Route::post('/siswa/pinjaman/{loan}/return', [LoanController::class, 'returnLoan'])->name('student.loans.return');
        Route::get('/siswa/profil', [ProfileController::class, 'index'])->name('student.profile');
        Route::put('/siswa/profil', [ProfileController::class, 'update'])->name('student.profile.update');
    });

    Route::prefix('admin')->middleware(\App\Http\Middleware\AdminMiddleware::class)->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('books', AdminBookController::class);
        Route::resource('students', AdminStudentController::class);
        Route::resource('categories', AdminCategoryController::class);
        
        // Loan Management
        Route::get('/loans', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/create', [AdminLoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [AdminLoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/pending', [AdminLoanController::class, 'index'])->name('loans.pending');
        Route::post('/loans/{loan}/approve', [AdminLoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/return', [AdminLoanController::class, 'returnManual'])->name('loans.return');
        Route::post('/loans/{loan}/reject', [AdminLoanController::class, 'reject'])->name('loans.reject');
        Route::post('/loans/{loan}/revert', [AdminLoanController::class, 'revert'])->name('loans.revert');
    });
});
