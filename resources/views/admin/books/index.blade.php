@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>📚 Books List</h1>
    <a href="{{ route('admin.books.create') }}" class="btn btn-success mb-3">Add New Book</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Copies</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->copies }}</td>
                <td>
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
