<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    public function dashboard()
    {
        try {
            $books = Book::all();

            $borrows = Borrow::where('user_id', Auth::id())
                ->where('status', 'borrowed')
                ->with('book')
                ->get();

            return view('student.dashboard', compact('books', 'borrows'));
        } catch (\Exception $e) {
            Log::error('Error in dashboard: '.$e->getMessage(), [
                'stack' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'An error occurred while loading the data. Please try again later.');
        }
    }

    public function borrow(Book $book)
    {
        if ($book->quantity < 1) {
            return back()->with('error', 'Book not available for borrowing.');
        }

        Borrow::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_at' => now()->addDays(7),
            'status' => 'borrowed',
        ]);

        $book->decrement('quantity');

        return back()->with('success', 'Book borrowed successfully!');
    }

    public function returnBook(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        $borrow->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        $borrow->book->increment('quantity');

         $borrow->delete();

        return back()->with('success', 'Book returned successfully!');
    }
}
