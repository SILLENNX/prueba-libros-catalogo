<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Con esta línea le ordenamos ejecutar el seeder que creamos en el paso 1
        $this->call(CatalogoSeeder::class);
    }
}
