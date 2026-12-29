<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Borrowing::with('book')->latest();

        match ($status) {
            'borrowed' => $query->whereNull('returned_at')->where('due_date', '>=', today()),
            'overdue'  => $query->whereNull('returned_at')->where('due_date', '<', today()),
            'returned' => $query->whereNotNull('returned_at'),
            default    => null,
        };

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create(): View
    {
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();
        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after:today'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->with('error', 'This book has no copies available to borrow.');
        }

        Borrowing::create([
            ...$validated,
            'borrowed_at' => today(),
        ]);

        $book->decrement('copies_available');

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->returned_at !== null) {
            return redirect()
                ->route('borrowings.index')
                ->with('error', 'This borrowing has already been returned.');
        }

        $borrowing->update([
            'returned_at' => today(),
        ]);

        $borrowing->book->increment('copies_available');

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}