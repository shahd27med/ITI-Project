<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');

        $students = User::where('role', 'student')
                        ->when($query, function($q) use ($query) {
                            return $q->where('id', $query)
                                     ->orWhere('name', 'like', "%{$query}%")
                                     ->orWhere('email', 'like', "%{$query}%");
                        })
                        ->get();

        return view('admin.students.search', compact('students', 'query'));
    }

    public function show(User $student)
    {
        $borrowedBooks = $student->borrows()->with('book')->get();
        return view('admin.students.show', compact('student', 'borrowedBooks'));
    }
}
