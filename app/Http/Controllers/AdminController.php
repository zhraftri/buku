<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Category;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalStudents = User::where('role', 'siswa')->count();
        $pendingReturnsCount = Loan::where('status', 'pending_return')->count();
        $activeLoansCount = Loan::where('status', 'borrowed')->count();
        $totalCategories = Category::count();
        
        $recentLoans = Loan::with(['user', 'book'])->latest()->take(10)->get();
        $latestBooks = Book::with('category')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalBooks', 
            'totalStudents', 
            'pendingReturnsCount', 
            'activeLoansCount',
            'totalCategories',
            'recentLoans',
            'latestBooks'
        ));
    }
}
