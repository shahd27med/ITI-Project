@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📊 Admin Dashboard</h1>

    <div class="row g-4">

        <!-- Total Books -->
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">📚 Total Books</h5>
                    <p class="card-text fs-2">{{ $booksCount }}</p>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">👨‍🎓 Total Students</h5>
                    <p class="card-text fs-2">{{ $studentsCount }}</p>
                </div>
            </div>
        </div>

        <!-- Borrowed Books -->
        <div class="col-md-4">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5 class="card-title">📖 Borrowed Books</h5>
                    <p class="card-text fs-2">{{ $borrowedCount }}</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Links -->
    <div class="mt-5">
        <h3>Quick Links</h3>
        <a href="{{ route('admin.books.index') }}" class="btn btn-primary me-2">Manage Books</a>
        <a href="{{ route('admin.students.search') }}" class="btn btn-success">Search Students</a>
    </div>
</div>
@endsection
