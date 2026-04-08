<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalStudents = User::where('role', 'siswa')->count();
        $pendingReturnsCount = Loan::where('status', 'pending_return')->count();
        
        return view('admin.dashboard', compact('totalBooks', 'totalStudents', 'pendingReturnsCount'));
    }
}
