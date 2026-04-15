<?php

namespace Database\Seeders;

use App\Models\Dish;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dish::create([
            'name' => 'Carpaccio',
            'description' => 'Mals rundvlees met parmezaanse kaas, pijnboompitten en truffelmayonaise.',
            'price' => 12.50,
            'category' => 'Voorgerecht',
        ]);

        Dish::create([
            'name' => 'Biefstuk van de haas',
            'description' => 'Met seizoensgroenten en pepersaus.',
            'price' => 24.95,
            'category' => 'Hoofdgerecht',
        ]);

        Dish::create([
            'name' => 'Dame Blanche',
            'description' => 'Vanille-ijs met warme chocoladesaus en slagroom.',
            'price' => 8.50,
            'category' => 'Nagerecht',
        ]);

        Dish::factory()->count(10)->create();
    }
}
