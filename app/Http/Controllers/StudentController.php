<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class StudentController extends Controller
{
    public function home()
    {
        $popularBooks = Book::with('category')->orderBy('views', 'desc')->take(4)->get();
        $collectionBooks = Book::with('category')->latest()->take(6)->get(); // Some generic collection
        $categories = Category::orderBy('name')->get();
        
        return view('student.home', compact('popularBooks', 'collectionBooks', 'categories'));
    }

    public function katalog()
    {
        $categories = Category::orderBy('name')->get();
        $activeCategory = null;
        $categorySlug = request('category');
        $search = trim((string) request('q', ''));
        $sort = request('sort', 'latest');

        $booksQuery = Book::with('category');

        if ($categorySlug) {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);
            $booksQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        if ($search !== '') {
            $booksQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        if ($sort === 'popular') {
            $booksQuery->orderByDesc('views');
        } elseif ($sort === 'az') {
            $booksQuery->orderBy('title');
        } else {
            $booksQuery->latest();
        }

        $books = $booksQuery->get();

        return view('student.katalog', compact('books', 'categories', 'activeCategory', 'categorySlug', 'search', 'sort'));
    }

    public function show($slug)
    {
        $book = Book::with('category')->where('slug', $slug)->firstOrFail();
        return view('student.show', compact('book'));
    }
}
