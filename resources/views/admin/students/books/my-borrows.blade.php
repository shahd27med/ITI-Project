@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>My Borrowed Books</h1>

    @if($borrows->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Borrowed At</th>
                <th>Return Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrows as $borrow)
            <tr>
                <td>{{ $borrow->book->title }}</td>
                <td>{{ $borrow->book->author }}</td>
               <td>{{ $borrow->created_at }}</td>

           <td>{{ $borrow->return_date ? $borrow->return_date : 'Not returned' }}</td>

                <td>
                    @if(!$borrow->return_date)
                    <form action="{{ route('student.books.return', $borrow) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Return</button>
                    </form>
                    @else
                    <span class="text-success">Returned</span>
                    @endif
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
