@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Add New Book</h1>

    <form action="{{ route('admin.books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" class="form-control" name="author" value="{{ old('author') }}" required>
        </div>

        <div class="mb-3">
            <label for="copies" class="form-label">Copies</label>
            <input type="number" class="form-control" name="copies" value="{{ old('copies', 1) }}" min="1" required>
        </div>

        <button type="submit" class="btn btn-success">Create Book</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
