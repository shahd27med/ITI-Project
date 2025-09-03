<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
      
        $books = Book::all();

        $borrows = Borrow::where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->with('book')
            ->get();

        return view('student.dashboard', compact('books', 'borrows'));
    }
}
