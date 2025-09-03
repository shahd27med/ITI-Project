@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Student Details</h1>

    <div class="mb-3">
        <strong>Name:</strong> {{ $student->name }}<br>
        <strong>Email:</strong> {{ $student->email }}<br>
    </div>

    <h3>Borrowed Books</h3>
    @if($borrowedBooks->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Borrowed At</th>
                <th>Return Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowedBooks as $borrow)
            <tr>
                <td>{{ $borrow->book->title }}</td>
                <td>{{ $borrow->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $borrow->return_date ? $borrow->return_date->format('d/m/Y H:i') : 'Not returned' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>This student has not borrowed any books yet.</p>
    @endif
</div>
@endsection
