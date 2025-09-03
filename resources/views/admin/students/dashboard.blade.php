@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">👩‍🎓 Student Dashboard</h1>

    <div class="row mb-5">
        <h3>📚 Available Books</h3>
        @forelse($availableBooks as $book)
            <div class="col-md-3 mb-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text">Author: {{ $book->author }}</p>
                        <p class="card-text">Quantity: {{ $book->quantity }}</p>

                        <form action="{{ route('student.books.borrow', $book->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm">Borrow</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No books available right now.</p>
        @endforelse
    </div>

    <div class="row">
        <h3>📖 My Borrowed Books</h3>
        @forelse($myBorrows as $borrow)
            <div class="col-md-3 mb-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">{{ $borrow->book->title }}</h5>
                        <p class="card-text">Borrowed At: {{ $borrow->borrowed_at->format('d M, Y') }}</p>
                        <p class="card-text">Due At: {{ $borrow->due_at->format('d M, Y') }}</p>
                        <p class="card-text">Status: {{ ucfirst($borrow->status) }}</p>

                        @if($borrow->status === 'borrowed')
                        <form action="{{ route('student.books.return', $borrow->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm">Return Book</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p>You have not borrowed any books yet.</p>
        @endforelse
    </div>
</div>
@endsection
