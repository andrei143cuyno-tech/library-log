@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="mb-0">Borrow a Book</h3>
            </div>

            <div class="card-body">

                @if($books->isEmpty())
                    <div class="alert alert-warning">
                        No books are currently available for borrowing.
                    </div>
                @else

                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Borrower Name</label>
                            <input type="text" name="borrower_name"
                                   class="form-control"
                                   value="{{ old('borrower_name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Borrower ID Number</label>
                            <input type="text" name="borrower_id_number"
                                   class="form-control"
                                   value="{{ old('borrower_id_number') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Book</label>
                            <select name="book_id" class="form-select" required>
                                <option value="">Choose a book</option>

                                @foreach($books as $book)
                                    <option value="{{ $book->id }}"
                                        @selected(old('book_id') == $book->id)>
                                        {{ $book->title }}
                                        ({{ $book->copies_available }} available)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date"
                                   class="form-control"
                                   min="{{ today()->addDay()->format('Y-m-d') }}"
                                   value="{{ old('due_date') }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Confirm Borrowing
                        </button>

                        <a href="{{ route('books.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </form>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
