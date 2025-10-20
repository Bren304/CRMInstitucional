<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            FacultadSeeder::class,
            CarreraSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Juan Rodriguez',
            'email' => 'jdrodriguezpabon@uts.edu.co',
        ]);

        User::factory()->create([
            'name' => 'Brennedy Muñoz',
            'email' => 'jhaderjha26@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
    }
}
