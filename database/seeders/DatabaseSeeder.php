<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::factory(15)->create();

        Borrowing::factory(4)->returned()->recycle($books)->create();
        Borrowing::factory(3)->recycle($books)->create();
        Borrowing::factory(3)->overdue()->recycle($books)->create();
    }
}
