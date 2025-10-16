<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'author_id' => 1,
                'title' => "Harry Potter and the Philosopher's Stone",
                'publisher' => "Bloomsbury",
                'year' => 1997,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'author_id' => 2,
                'title' => "A Game of Thrones",
                'publisher' => "Bantam Books",
                'year' => 1996,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'author_id' => 3,
                'title' => "Kafka on the Shore",
                'publisher' => "Shinchosha",
                'year' => 2002,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'author_id' => 4,
                'title' => "Murder on the Orient Express",
                'publisher' => "Collins Crime Club",
                'year' => 1934,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'author_id' => 5,
                'title' => "American Gods",
                'publisher' => "William Morrow",
                'year' => 2001,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
