<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Roger Delgadillo candia',
            'email' => 'roger.delgadillo@admin.com',
            'password' => bcrypt('12345678'),
            'email_verified_at' => now(),
        ]);

        User::factory(10)->create();
    }
}
