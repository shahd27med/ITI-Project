@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">📚 Available Books</h2>

    @if($books->isEmpty())
        <div class="alert alert-info text-center">No books available right now.</div>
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
                        <div class="card-footer text-center bg-white">
                            <small class="text-muted">
                                Added: {{ $book->created_at->format('Y-m-d') }} <br>
                                Updated: {{ $book->updated_at->format('Y-m-d') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
