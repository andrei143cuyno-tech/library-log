@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="mb-0">Add New Book</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Book Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control"
                       value="{{ old('author') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control"
                       value="{{ old('isbn') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control"
                       value="{{ old('category') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Available Copies</label>
                <input type="number" name="copies_available"
                       class="form-control" min="0"
                       value="{{ old('copies_available', 1) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Book
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
