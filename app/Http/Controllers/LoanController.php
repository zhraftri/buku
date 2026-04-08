<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function create(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $categorySlug = $request->get('category');
        $search = trim((string) $request->get('q', ''));
        $sort = $request->get('sort', 'available');

        $booksQuery = Book::with('category');

        if ($categorySlug) {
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

        if ($sort === 'latest') {
            $booksQuery->latest();
        } elseif ($sort === 'az') {
            $booksQuery->orderBy('title');
        } else {
            $booksQuery->orderByDesc('stock')->orderBy('title');
        }

        $books = $booksQuery->get();

        return view('student.borrow', compact('books', 'categories', 'categorySlug', 'search', 'sort'));
    }

    public function index()
    {
        $userId = auth()->id();

        $activeLoans = Loan::with('book.category')
            ->where('user_id', $userId)
            ->whereNull('returned_date')
            ->latest('borrow_date')
            ->get();

        $historyLoans = Loan::with('book.category')
            ->where('user_id', $userId)
            ->whereNotNull('returned_date')
            ->latest('returned_date')
            ->get();

        return view('student.loans', compact('activeLoans', 'historyLoans'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'borrow_date' => 'required|date|after_or_equal:today',
        ]);

        if (($book->stock ?? 0) <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        $existingLoan = Loan::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereNull('returned_date')
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Buku ini masih kamu pinjam.');
        }

        $borrowDate = Carbon::parse($request->borrow_date)->startOfDay();
        $dueDate = $borrowDate->copy()->addDays(10);

        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => $borrowDate->toDateString(),
            'due_date' => $dueDate->toDateString(),
            'status' => 'borrowed',
        ]);

        $book->decrement('stock');

        return redirect()->route('student.loans')->with('success', 'Peminjaman berhasil dibuat. Batas pengembalian 10 hari.');
    }

    public function returnLoan(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->returned_date) {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        $returnedDate = Carbon::today();
        $dueDate = Carbon::parse($loan->due_date)->startOfDay();
        $lateDays = $returnedDate->gt($dueDate) ? $dueDate->diffInDays($returnedDate) : 0;
        $fine = $lateDays * 1000;

        $loan->update([
            'returned_date' => $returnedDate->toDateString(),
            'fine' => $fine,
            'status' => 'returned',
        ]);

        $loan->book()->increment('stock');

        $message = $fine > 0
            ? 'Buku berhasil dikembalikan. Denda Rp ' . number_format($fine, 0, ',', '.') . '.'
            : 'Buku berhasil dikembalikan. Terima kasih!';

        return redirect()->route('student.loans')->with('success', $message);
    }
}
