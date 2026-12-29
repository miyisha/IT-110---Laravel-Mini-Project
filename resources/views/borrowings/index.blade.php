@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

<ul class="nav nav-pills mb-3">
    @foreach (['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => $key]) }}">
                {{ $label }}
            </a>
        </li>
    @endforeach
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Book</th>
                    <th>Borrower</th>
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $borrowing)
                    <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
                        <td>
                            <a href="{{ route('books.show', $borrowing->book) }}">{{ $borrowing->book->title }}</a>
                        </td>
                        <td>
                            {{ $borrowing->borrower_name }}
                            <div class="small text-muted">{{ $borrowing->borrower_id_number }}</div>
                        </td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge {{ $borrowing->status === 'Returned' ? 'bg-success' : ($borrowing->status === 'Overdue' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $borrowing->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if ($borrowing->returned_at === null)
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Return</button>
                                </form>
                            @else
                                <span class="text-muted small">Returned {{ $borrowing->returned_at->format('M d, Y') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No borrowing records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection