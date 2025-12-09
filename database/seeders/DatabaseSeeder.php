<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FacultadSeeder::class,
            ProgramaSeeder::class,
            CarreraSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Juan Rodriguez',
            'email' => 'jdrodriguezpabon@uts.edu.co',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'estado' => false,
        ]);

        User::factory()->create([
            'name' => 'Brennedy Muñoz',
            'email' => 'jhaderjha26@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'estado' => true,
        ]);
    }
}
