@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📊 Admin Dashboard</h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">📚 Total Books</h5>
                    <p class="card-text fs-3">{{ $booksCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">👨‍🎓 Total Students</h5>
                    <p class="card-text fs-3">{{ $studentsCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">📖 Borrowed Books</h5>
                    <p class="card-text fs-3">{{ $borrowedCount }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
