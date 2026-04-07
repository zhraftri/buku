<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalStudents = User::where('role', 'siswa')->count();
        
        return view('admin.dashboard', compact('totalBooks', 'totalStudents'));
    }
}
