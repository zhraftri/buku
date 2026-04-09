<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhereHas('category', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('stock', '>', 0);
            } elseif ($request->availability === 'out_of_stock') {
                $query->where('stock', 0);
            }
        }

        $books = $query->paginate(10);
        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories', 'request'));
    }

    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer|min:1',
            'description' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'cropped_cover' => 'required' // Make it mandatory as requested
        ]);

        $data = $request->except(['cover', 'cropped_cover']);

        if ($request->filled('cropped_cover')) {
            $image_64 = $request->cropped_cover; // expect data:image/png;base64,xxxx
            $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];
            $replace = substr($image_64, 0, strpos($image_64, ',')+1);
            $image = str_replace($replace, '', $image_64);
            $image = str_replace(' ', '+', $image);
            $imageName = 'books/' . time() . '.' . $extension;
            Storage::disk('public')->put($imageName, base64_decode($image));
            $data['cover'] = '/storage/' . $imageName;
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer|min:1',
            'description' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
        ]);

        $data = $request->except(['cover', 'cropped_cover']);

        if ($request->filled('cropped_cover')) {
            // Delete old cover
            if ($book->cover) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $book->cover));
            }

            $image_64 = $request->cropped_cover;
            $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];
            $replace = substr($image_64, 0, strpos($image_64, ',')+1);
            $image = str_replace($replace, '', $image_64);
            $image = str_replace(' ', '+', $image);
            $imageName = 'books/' . time() . '.' . $extension;
            Storage::disk('public')->put($imageName, base64_decode($image));
            $data['cover'] = '/storage/' . $imageName;
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $book->cover));
        }
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
