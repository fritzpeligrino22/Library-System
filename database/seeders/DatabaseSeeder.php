<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sample accounts (password for all of them: "password"):
     *   admin@libraryhub.test - admin (can also delete)
     *   staff@libraryhub.test - librarian (add / edit books and categories)
     *   ana@libraryhub.test, ben@libraryhub.test, carla@libraryhub.test - members
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Admin', 'email' => 'admin@libraryhub.test', 'role' => 'admin']);
        User::factory()->create(['name' => 'Librarian', 'email' => 'staff@libraryhub.test', 'role' => 'staff']);
        User::factory()->create(['name' => 'Ana Reyes', 'email' => 'ana@libraryhub.test', 'role' => 'member']);
        User::factory()->create(['name' => 'Ben Cruz', 'email' => 'ben@libraryhub.test', 'role' => 'member']);
        User::factory()->create(['name' => 'Carla Mendoza', 'email' => 'carla@libraryhub.test', 'role' => 'member']);

        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
