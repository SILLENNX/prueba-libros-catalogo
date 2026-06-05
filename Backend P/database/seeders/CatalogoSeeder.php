<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Genere;
use App\Models\Book;
use Illuminate\Support\Facades\Hash;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insertar los 3 Géneros obligatorios
        $gen1 = Genere::create(['name' => 'Art & Photography']);
        $gen2 = Genere::create(['name' => 'Biographies']);
        $gen3 = Genere::create(['name' => 'Business & Money']);

        // 2. Insertar los 3 Usuarios (La contraseña de todos será 'password')
        $user1 = User::create([
            'fullname' => 'David Méndez',
            'username' => 'david@correo.com',
            'passwd' => Hash::make('password'),
            'state' => 'ACT'
        ]);

        $user2 = User::create([
            'fullname' => 'Alejandro Cuellar',
            'username' => 'alex@correo.com',
            'passwd' => Hash::make('password'),
            'state' => 'ACT'
        ]);

        $user3 = User::create([
            'fullname' => 'Usuario Prueba',
            'username' => 'test@correo.com',
            'passwd' => Hash::make('password'),
            'state' => 'ACT'
        ]);

        // 3. Insertar los 8 Libros distribuidos
        Book::create([
            'name' => 'Of White and Shady',
            'summary' => 'A novel about light and shadows.',
            'price' => 15.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=500',
            'gen_id' => $gen1->id,
            'usr_id' => $user1->id
        ]);

        Book::create([
            'name' => 'Dune Messiah',
            'summary' => 'The sci-fi masterpiece continuation.',
            'price' => 30.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?w=500',
            'gen_id' => $gen2->id,
            'usr_id' => $user1->id
        ]);

        Book::create([
            'name' => 'Joker',
            'summary' => 'The tragic story behind the smile.',
            'price' => 46.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1610116306796-6ebd3051c330?w=500',
            'gen_id' => $gen1->id,
            'usr_id' => $user2->id
        ]);

        Book::create([
            'name' => 'Peter and the Wolf',
            'summary' => 'Classic children tale with music.',
            'price' => 30.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=500',
            'gen_id' => $gen3->id,
            'usr_id' => $user2->id
        ]);

        Book::create([
            'name' => 'Business Basics',
            'summary' => 'How to master management.',
            'price' => 25.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1614849963640-9cc74b2a826f?w=500',
            'gen_id' => $gen3->id,
            'usr_id' => $user3->id
        ]);

        Book::create([
            'name' => 'Creative Photography',
            'summary' => 'Capture the world with your lens.',
            'price' => 18.50,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=500',
            'gen_id' => $gen1->id,
            'usr_id' => $user3->id
        ]);

        Book::create([
            'name' => 'Steve Jobs Bio',
            'summary' => 'The exclusive biography.',
            'price' => 35.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=500',
            'gen_id' => $gen2->id,
            'usr_id' => $user1->id
        ]);

        Book::create([
            'name' => 'The Lean Startup',
            'summary' => 'How constant innovation creates radical success.',
            'price' => 22.00,
            'state' => 'ACT',
            'image' => 'https://images.unsplash.com/photo-1515847049296-a281d6401047?w=500',
            'gen_id' => $gen3->id,
            'usr_id' => $user2->id
        ]);
    }
}
