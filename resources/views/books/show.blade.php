@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Details</h2>

    <a href="{{ route('books.index') }}" class="btn btn-secondary">
        Back to Books
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h4>{{ $book->title }}</h4>
    </div>

    <div class="card-body">
        <p><strong>Author:</strong> {{ $book->author }}</p>
        <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p><strong>Category:</strong> {{ $book->category }}</p>
        <p><strong>Available Copies:</strong> {{ $book->copies_available }}</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Borrowing History</h4>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Borrower</th>
                        <th>Borrower ID</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($book->borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->borrower_name }}</td>
                            <td>{{ $borrowing->borrower_id_number }}</td>
                            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>
                                {{ $borrowing->returned_at
                                    ? $borrowing->returned_at->format('M d, Y')
                                    : 'Not yet returned' }}
                            </td>
                            <td>
                                @if($borrowing->returned_at)
                                    <span class="badge bg-success">Returned</span>
                                @elseif($borrowing->due_date->isPast())
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning text-dark">Borrowed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No borrowing history for this book.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
