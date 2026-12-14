@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Library Books</h2>

    <a href="{{ route('books.create') }}" class="btn btn-primary">
        + Add Book
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Available Copies</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->isbn }}</td>
                            <td>{{ $book->category }}</td>
                            <td>{{ $book->copies_available }}</td>

                            <td>
                                <a href="{{ route('books.show', $book->id) }}"
                                   class="btn btn-info btn-sm">View</a>

                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('books.destroy', $book->id) }}"
                                      method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this book?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No books available. Add your first book!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
