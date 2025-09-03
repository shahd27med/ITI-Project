
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📖 My Borrowed Books</h1>

    @if($borrows->count())
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Book Title</th>
                    <th>Borrowed At</th>
                    <th>Due At</th>
                    <th>Returned At</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrows as $borrow)
                <tr>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ $borrow->borrowed_at->format('Y-m-d') }}</td>
                    <td>{{ $borrow->due_at->format('Y-m-d') }}</td>
                    <td>{{ $borrow->returned_at ? $borrow->returned_at->format('Y-m-d') : '-' }}</td>
                    <td>{{ ucfirst($borrow->status) }}</td>
                    <td>
                        @if($borrow->status === 'borrowed')
                        <form action="{{ route('student.books.return', $borrow->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning">Return</button>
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
        <p class="text-muted">You have not borrowed any books.</p>
    @endif
</div>
@endsection
