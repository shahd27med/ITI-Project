<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\BorrowController;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// -------------------
// Admin Routes
// -------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Books CRUD
    Route::resource('books', BookController::class)->names([
        'index'   => 'books.index',
        'create'  => 'books.create',
        'store'   => 'books.store',
        'show'    => 'books.show',
        'edit'    => 'books.edit',
        'update'  => 'books.update',
        'destroy' => 'books.destroy',
    ]);

    // Student search & show
    Route::get('students/search', [StudentController::class, 'search'])->name('students.search');
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Profile management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// -------------------
// Student Routes
// -------------------
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [App\Http\Controllers\Student\BorrowController::class, 'dashboard'])->name('dashboard');
    Route::get('books', [App\Http\Controllers\Student\BookController::class, 'index'])->name('books.index');
    Route::post('books/{book}/borrow', [App\Http\Controllers\Student\BorrowController::class, 'borrow'])->name('books.borrow');
    Route::post('borrows/{borrow}/return', [App\Http\Controllers\Student\BorrowController::class, 'returnBook'])->name('books.return');
});

// -------------------
// Common Dashboard Redirect
// -------------------
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user && $user->role === 'student') {
        return redirect()->route('student.dashboard');
    }

    abort(403, 'Unauthorized');
})->middleware('auth')->name('dashboard');

// -------------------
// Auth Routes (Breeze)
// -------------------
require __DIR__.'/auth.php';
