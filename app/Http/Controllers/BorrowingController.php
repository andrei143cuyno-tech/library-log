<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    // Display borrowing records
    public function index(Request $request)
    {
        $query = Borrowing::with('book')->latest();

        if ($request->status === 'returned') {
            $query->whereNotNull('returned_at');
        } elseif ($request->status === 'overdue') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '<', today());
        } elseif ($request->status === 'borrowed') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '>=', today());
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Show the borrowing form
    public function create()
{
    $books = Book::where('copies_available', '>', 0)->get();

    return view('borrowings.create', compact('books'));
}

    // Borrow a book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book has no available copies.',
                ]);
            }

            $book->decrement('copies_available');

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
            ]);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    // Return a borrowed book
    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $record = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($record->returned_at !== null) {
                throw ValidationException::withMessages([
                    'return' => 'This book has already been returned.',
                ]);
            }

            $book = Book::whereKey($record->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $record->update([
                'returned_at' => today(),
            ]);

            $book->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
