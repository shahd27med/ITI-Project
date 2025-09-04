@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📚 Manage Books</h2>
        <a href="{{ route('admin.books.create') }}" class="btn btn-success">
            ➕ Add New Book
        </a>
    </div>

    @if($books->isEmpty())
        <div class="alert alert-info text-center">No books found.</div>
    @else
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg border-0 h-100">
                        <img src="https://via.placeholder.com/300x180.png?text=Book+Cover" class="card-img-top" alt="Book Cover">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-primary">{{ $book->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">✍️ {{ $book->author ?? 'Unknown Author' }}</h6>
                            <p class="card-text small flex-grow-1">
                                <strong>ID:</strong> {{ $book->id }} <br>
                                <strong>ISBN:</strong> {{ $book->isbn ?? 'N/A' }} <br>
                                <strong>Quantity:</strong> {{ $book->quantity ?? 0 }} <br>
                                <strong>Copies:</strong> {{ $book->copies ?? 0 }} <br>
                            </p>
                            <p class="card-text">{{ Str::limit($book->description, 80, '...') }}</p>
                        </div>
                        <div class="card-footer bg-white text-center">
                            <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
