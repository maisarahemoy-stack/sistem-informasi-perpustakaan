<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Book;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'details.book.category'])
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    // Menampilkan formulir tambah peminjaman
    public function create()
    {
        $members = Member::orderBy('name')->get();

        $books = Book::with('category')
            ->where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'books' => ['required', 'array', 'min:1'],
            'books.*.book_id' => ['required', 'distinct', 'exists:books,id'],
            'books.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $borrowing = Borrowing::create([
                'member_id' => $validated['member_id'],
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'borrowed',
            ]);

            foreach ($validated['books'] as $item) {
                $book = Book::whereKey($item['book_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($book->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'books' => 'Stok buku ' . $book->title . ' tidak mencukupi.',
                    ]);
                }

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                ]);

                $book->decrement('stock', $item['quantity']);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    // Menampilkan detail peminjaman
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'details.book.category']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.show', $borrowing);
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        return redirect()->route('borrowings.show', $borrowing);
    }

    public function destroy(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index')
            ->with('error', 'Transaksi tidak dapat dihapus. Gunakan fitur pengembalian buku.');
    }

    // Mengembalikan buku
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.show', $borrowing)
                ->with('error', 'Buku pada transaksi ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->load('details.book');

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stock', $detail->quantity);
            }

            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now(),
            ]);
        });

        return redirect()->route('borrowings.show', $borrowing)
            ->with('success', 'Buku berhasil dikembalikan dan stok telah diperbarui.');
    }
}
