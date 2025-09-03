@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Book Details: {{ $book->title }}</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>ID:</strong> {{ $book->id }}</li>
        <li class="list-group-item"><strong>Title:</strong> {{ $book->title }}</li>
        <li class="list-group-item"><strong>Author:</strong> {{ $book->author }}</li>
        <li class="list-group-item"><strong>Quantity:</strong> {{ $book->quantity }}</li>
        <li class="list-group-item"><strong>Created at:</strong> {{ $book->created_at }}</li>
        <li class="list-group-item"><strong>Updated at:</strong> {{ $book->updated_at }}</li>
    </ul>

    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Back to list</a>
</div>
@endsection
