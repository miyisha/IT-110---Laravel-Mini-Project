@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{{ $book->title }}</h2>
    <div>
        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary">Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to Books</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Author:</strong> {{ $book->author }}</p>
        <p class="mb-1"><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p class="mb-1"><strong>Category:</strong> {{ $book->category }}</p>
        <p class="mb-0"><strong>Copies Available:</strong> {{ $book->copies_available }}</p>
    </div>
</div>

<h4>Borrowing History</h4>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Borrower</th>
                    <th>ID Number</th>
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Returned Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($book->borrowings as $borrowing)
                    <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->returned_at?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $borrowing->status === 'Returned' ? 'bg-success' : ($borrowing->status === 'Overdue' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $borrowing->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No borrowing history for this book.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection