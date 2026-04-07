<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class StudentController extends Controller
{
    public function home()
    {
        $popularBooks = Book::orderBy('views', 'desc')->take(4)->get();
        $collectionBooks = Book::latest()->take(6)->get(); // Some generic collection
        
        return view('student.home', compact('popularBooks', 'collectionBooks'));
    }

    public function katalog()
    {
        $books = Book::all();
        return view('student.katalog', compact('books'));
    }

    public function show($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        return view('student.show', compact('book'));
    }
}
