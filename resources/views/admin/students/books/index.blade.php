@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Available Books</h1>

    @if($books->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Available Copies</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->copies }}</td>
                <td>
                    @if($book->copies > 0)
                    <form action="{{ route('student.books.borrow', $book) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Borrow</button>
                    </form>
                    @else
                    <span class="text-danger">Not available</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>No books available.</p>
    @endif
</div>
@endsection
