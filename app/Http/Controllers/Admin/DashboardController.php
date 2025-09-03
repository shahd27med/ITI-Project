<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrow;

class DashboardController extends Controller
{
    public function index()
    {
        $booksCount = Book::count();
        $studentsCount = User::where('role', 'student')->count();
        $borrowedCount = Borrow::count();

        return view('admin.dashboard', compact('booksCount', 'studentsCount', 'borrowedCount'));
    }
}
