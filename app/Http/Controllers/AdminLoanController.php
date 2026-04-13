<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminLoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Loan::with(['user', 'book'])->latest();
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $loans = $query->paginate(10)->withQueryString();

        return view('admin.loans.index', compact('loans', 'status'));
    }

    public function create(Request $request)
    {
        $students = User::where('role', 'siswa')->orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();
        $selectedBookId = $request->get('book_id');
        return view('admin.loans.create', compact('students', 'books', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($request->book_id);
        
        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku ini sudah habis.');
        }

        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => 'borrowed',
        ]);

        $book->decrement('stock');

        return redirect()->route('admin.loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending_return') {
            return back()->with('error', 'Peminjaman ini tidak dalam status menunggu pengembalian.');
        }

        return $this->processReturn($loan, 'Pengembalian disetujui.');
    }

    public function returnManual(Loan $loan)
    {
        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Peminjaman ini tidak sedang aktif.');
        }

        return $this->processReturn($loan, 'Buku berhasil dikembalikan secara manual.');
    }

    private function processReturn(Loan $loan, $successMessage)
    {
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
            ? $successMessage . ' Denda Rp ' . number_format($fine, 0, ',', '.') . ' telah dicatat.'
            : $successMessage . ' Buku telah kembali ke stok.';

        return back()->with('success', $message);
    }

    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending_return') {
            return back()->with('error', 'Peminjaman ini tidak dalam status menunggu pengembalian.');
        }

        $loan->update([
            'status' => 'borrowed',
        ]);

        return back()->with('success', 'Permintaan pengembalian ditolak. Status kembali menjadi sedang dipinjam.');
    }

    public function revert(Loan $loan)
    {
        if ($loan->status !== 'returned') {
            return back()->with('error', 'Hanya peminjaman yang sudah dikembalikan yang bisa dibatalkan.');
        }

        $loan->update([
            'returned_date' => null,
            'fine' => 0,
            'status' => 'pending_return',
        ]);

        $loan->book()->decrement('stock');

        return back()->with('success', 'Pengembalian dibatalkan. Status kembali menjadi menunggu persetujuan.');
    }
}
