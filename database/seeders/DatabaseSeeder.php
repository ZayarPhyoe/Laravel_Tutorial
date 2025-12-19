<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\FileSeeder;
use Database\Seeders\TestSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory(50)->create();

        // User::factory()
        //     ->times(50)
        //     ->hasPosts(1)
        //     ->create();

        $this->call([
            UserSeeder::class,
            PostSeeder::class,
        ]);
    }
}
