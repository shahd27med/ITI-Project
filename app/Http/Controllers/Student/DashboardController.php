<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
    $booksCount = \App\Models\Book::count();
    $borrowedCount = auth()->user()->borrows()->count();

    return view('student.dashboard', compact('booksCount', 'borrowedCount'));
}
}
