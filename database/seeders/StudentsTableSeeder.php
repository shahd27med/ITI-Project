<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentsTableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "student$i@example.com"],
                [
                    'name' => "Student $i",
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]
            );
        }
    }
}
