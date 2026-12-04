<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Book::factory()->count(30)->create();

        // Make three books unavailable.
        Book::query()
            ->inRandomOrder()
            ->limit(3)
            ->update(['quantity' => 0]);

        Member::factory()->count(20)->create();
    }
}
