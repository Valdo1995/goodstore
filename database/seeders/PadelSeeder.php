<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PadelProduct;
class PadelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PadelProduct::create([
            'name' => 'Nox Equation',
            'slug' => 'nox-equation',
            'price' => 2500000,
            'image' => 'images/noxequation.jpg'
        ]);

        PadelProduct::create([
            'name' => 'Nox Hero Blue',
            'slug' => 'nox-hero-blue',
            'price' => 2000000,
            'image' => 'images/noxheroblue.jpg'
        ]);

        PadelProduct::create([
            'name' => 'Nox Ventus',
            'slug' => 'nox-ventus',
            'price' => 2800000,
            'image' => 'images/noxventus.jpg'
        ]);

        PadelProduct::create([
            'name' => 'Nox Shoes',
            'slug' => 'nox-shoes',
            'price' => 3000000,
            'image' => 'images/noxshoes.jpg'
        ]);

        PadelProduct::create([
            'name' => 'Bull Padel',
            'slug' => 'bull-padel',
            'price' => 3500000,
            'image' => 'images/bullpade.jpg'
        ]);
    }
}
