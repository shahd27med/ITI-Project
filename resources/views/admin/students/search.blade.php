@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Search Students</h1>

    <form action="{{ route('admin.students.search') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search by ID, name, or email" value="{{ $query ?? '' }}">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    @if(isset($students) && $students->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>
                    <a href="{{ route('admin.students.show', $student) }}" class="btn btn-info btn-sm">View Details</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @elseif(isset($students))
    <p>No students found.</p>
    @endif
</div>
@endsection
