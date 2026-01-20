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
            'name' => 'Supplier Satu',
            'email' => 'supplier1@example.com',
            'username' => 'supplier1', // Tambahkan username jika diperlukan validasi
            'password' => bcrypt('password'),
            'type' => '2', // 2 = User Biasa / Supplier
        ]);

        User::factory()->create([
            'name' => 'Supplier Dua',
            'email' => 'supplier2@example.com',
            'username' => 'supplier2',
            'password' => bcrypt('password'),
            'type' => '2', // 2 = User Biasa / Supplier
        ]);
    }
}
