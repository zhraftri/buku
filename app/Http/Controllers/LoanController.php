<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{

    public function checkout(Book $book)
    {
        if (($book->stock ?? 0) <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        $existingLoan = Loan::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereNull('returned_date')
            ->first();

        if ($existingLoan) {
            return redirect()->route('student.loans')->with('error', 'Buku ini masih kamu pinjam.');
        }

        return view('student.checkout', compact('book'));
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

        if ($loan->returned_date || $loan->status === 'pending_return') {
            return back()->with('error', 'Buku ini sudah dikembalikan atau sedang menunggu verifikasi.');
        }

        $loan->update([
            'status' => 'pending_return',
        ]);

        return redirect()->route('student.loans')->with('success', 'Permintaan pengembalian berhasil dikirim. Silakan serahkan buku ke admin untuk verifikasi.');
    }
}
