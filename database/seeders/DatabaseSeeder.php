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

       \App\Models\User::create([
        'name' => 'Admin Sukarasa',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
        ]);

        \App\Models\User::create([
        'name' => 'Kasir Cantika',
        'email' => 'kasir@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'kasir'
        ]);

    // Buat Menu
    $menus = [
       
        ['name' => 'Mie Ayam Original', 'category' => 'mie_ayam', 'price' => 10000, 'image' => 'mie_original.jpg'],
        ['name' => 'Mie Ayam Ceker', 'category' => 'mie_ayam', 'price' => 13000, 'image' => 'mie_ceker.jpg'],
        ['name' => 'Mie Ayam Bakso', 'category' => 'mie_ayam', 'price' => 13000, 'image' => 'mie_bakso.jpg'],
        ['name' => 'Mie Ayam pangsit', 'category' => 'mie_ayam', 'price' => 13000, 'image' => 'mie_pangsit.jpg'],
        
        // Bakso
        ['name' => 'Bakso Original', 'category' => 'bakso', 'price' => 10000, 'image' => 'bakso_original.jpg'],
        ['name' => 'Bakso Urat', 'category' => 'bakso', 'price' => 13000, 'image' => 'bakso_urat.jpg'],
        ['name' => 'Bakso pangsit', 'category' => 'bakso', 'price' => 13000, 'image' => 'bakso_pangsit.jpg'],
        
        // Minuman
        ['name' => 'Es Teh', 'category' => 'minuman', 'price' => 3000, 'image' => 'es_teh.jpg'],
        ['name' => 'Teh Anget', 'category' => 'minuman', 'price' => 3000, 'image' => 'teh_anget.jpg'],
        ['name' => 'Es Jeruk', 'category' => 'minuman', 'price' => 4000, 'image' => 'es_jeruk.jpg'],
        ['name' => 'Jeruk Anget', 'category' => 'minuman', 'price' => 4000, 'image' => 'jeruk_anget.jpg'],
        ['name' => 'Kopi', 'category' => 'minuman', 'price' => 4000, 'image' => 'kopi.jpg'],
    ];
    foreach ($menus as $m) \App\Models\Menu::create($m);
    }
}
