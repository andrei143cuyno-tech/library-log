@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Borrowing Log</h2>

    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        + Borrow a Book
    </a>
</div>

<!-- Status Filter -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form action="{{ route('borrowings.index') }}" method="GET"
              class="row align-items-end">

            <div class="col-md-4">
                <label class="form-label">Filter by Status</label>

                <select name="status" class="form-select">
                    <option value="">All Records</option>
                    <option value="borrowed"
                        @selected(request('status') == 'borrowed')>
                        Borrowed
                    </option>
                    <option value="overdue"
                        @selected(request('status') == 'overdue')>
                        Overdue
                    </option>
                    <option value="returned"
                        @selected(request('status') == 'returned')>
                        Returned
                    </option>
                </select>
            </div>

            <div class="col-md-3 mt-3 mt-md-0">
                <button type="submit" class="btn btn-dark">
                    Filter
                </button>

                <a href="{{ route('borrowings.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </form>

    </div>
</div>

<!-- Borrowing Records -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Borrower ID</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($borrowings as $borrowing)

                        <tr>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->borrower_name }}</td>
                            <td>{{ $borrowing->borrower_id_number }}</td>

                            <td>
                                {{ $borrowing->borrowed_at->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>

                            <td>
                                @if($borrowing->returned_at)
                                    <span class="badge bg-success">
                                        Returned
                                    </span>

                                @elseif($borrowing->due_date->isPast())
                                    <span class="badge bg-danger">
                                        Overdue
                                    </span>

                                @else
                                    <span class="badge bg-warning text-dark">
                                        Borrowed
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if(!$borrowing->returned_at)

                                    <form action="{{ route('borrowings.return', $borrowing->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Confirm book return?')">
                                            Return Book
                                        </button>

                                    </form>

                                @else
                                    <span class="text-muted">
                                        Completed
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No borrowing records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
