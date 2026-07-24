<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CustomerSeeder::class,
            CardTypeSeeder::class,
            CardDesignSeeder::class,
            LocationSeeder::class,
            CategorySeeder::class,
            BlogPostSeeder::class,
            TestimonialSeeder::class,
            CardAccountingSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
