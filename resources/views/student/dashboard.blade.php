@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">📚 Student Dashboard</h1>

 
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h2>Available Books</h2>
    @if($books->count())
        <table class="table table-bordered table-striped mb-5">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->quantity }}</td>
                        <td>
                            @if($book->quantity > 0)
                                <form action="{{ route('student.books.borrow', $book->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Borrow</button>
                                </form>
                            @else
                                <span class="text-danger">Not Available</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No books available.</p>
    @endif

   
    <h2>My Borrowed Books</h2>
    @if($borrows->count())
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Book Title</th>
                    <th>Borrowed At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrows as $borrow)
                    <tr>
                        <td>{{ $borrow->book->title }}</td>
                        <td>{{ $borrow->borrowed_at}}</td>
                        <td>
                            <form action="{{ route('student.books.return', $borrow->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Return</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>You have not borrowed any books yet.</p>
    @endif

</div>
@endsection
