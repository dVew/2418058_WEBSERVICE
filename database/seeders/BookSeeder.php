<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Laskar Pelangi',    'author' => 'Andrea Hirata',             'year' => 2005, 'stock' => 10],
            ['title' => 'Bumi Manusia',       'author' => 'Pramoedya Ananta Toer',     'year' => 1980, 'stock' => 7],
            ['title' => 'Pedoman Akademik ITN',    'author' => 'Dosen ITN',               'year' => 2026, 'stock' => 5],
            ['title' => 'Ayat-Ayat Cinta',   'author' => 'Habiburrahman El Shirazy',  'year' => 2004, 'stock' => 8],
            ['title' => 'Sang Pemimpi',       'author' => 'Andrea Hirata',             'year' => 2006, 'stock' => 6],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}