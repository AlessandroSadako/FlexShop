<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $categories = [
            "Elettronica",
            "Abbigliamento",
            "Salute e Bellezza",
            "Casa e Giardinaggio",
            "Giocattoli",
            "Sport",
            "Animali Domestici",
            "Libri e Riviste",
            "Accessori",
            "Motori"
        ];
        
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
