<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BooksTableSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'copies' => 5],
            ['title' => '1984', 'author' => 'George Orwell', 'copies' => 3],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'copies' => 4],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'copies' => 6],
            ['title' => 'Moby Dick', 'author' => 'Herman Melville', 'copies' => 2],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}
