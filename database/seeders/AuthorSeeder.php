<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            [
                'name' => 'J.K. Rowling',
                'country' => 'United Kingdom',
                'bio' => 'Author of the Harry Potter series.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'George R.R. Martin',
                'country' => 'United States',
                'bio' => 'Author of A Song of Ice and Fire.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Haruki Murakami',
                'country' => 'Japan',
                'bio' => 'Contemporary Japanese writer.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Agatha Christie',
                'country' => 'United Kingdom',
                'bio' => 'Queen of mystery novels.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Neil Gaiman',
                'country' => 'United Kingdom',
                'bio' => 'Fantasy and graphic novel author.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
