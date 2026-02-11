<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     Product::create([
        'category_id' => 1,
        'name' => 'Iphone 17',
        'slug' => 'iphone-17',
        'price' => 25000000,
        'image' => 'images/iphone17.jpg',
        'description' => 'Iphone17 dengan fitur kamera canggih banget dah'
     ]);

     Product::create([
        'category_id' => 1,
        'name' => 'Macbook Air',
        'slug' => 'macbook-air',
        'price' => 15000000,
        'image' => 'images/macbookair.png',
        'description' => 'Macbook Air 2026 Keluaran Terbaru Fitur Canggih Bekerja'
     ]);

     Product::create([
        'category_id' => 2,
        'name' => 'Asus Vivobook',
        'slug' => 'asus-vivobook',
        'price' => 10000000,
        'image' => 'images/asusvivobook14.jpg',
        'description' => 'Asus Vivobook Fitur Canggih Cocok Untuk Berkerja Developer'
     ]);

     Product::create([
        'category_id' => 2,
        'name' => 'Asus Zenbook',
        'slug' => 'asus-zenbook',
        'price' => 12000000,
        'image' => 'images/asuszenbook.jpg',
        'description' => 'Asus Zenbook Keluaran Terbaru Fitur Canggih Laptop Kekinian Gammers'
     ]);

    Product::create([
        'category_id' => 3,
        'name' => 'Samsung S26',
        'slug' => 'samsung-s-26',
        'price' => 8000000,
        'image' => 'images/samsung26.jpg',
        'description' => 'Hp Samsung Galaxy S26 Fitur Kamera Canggih Super Dimensi'
    ]);

    Product::create([
        'category_id' => 4,
        'name' => 'Adidas SL 72',
        'slug' => 'adidas-sl-72',
        'price' => 2000000,
        'image' => 'images/adidassl72.png',
        'description' => 'Sepatu Adidas Ala Anaka Tahun 70an'
    ]);

    Product::create([
        'category_id' => 4,
        'name' => 'Adidas ZX',
        'slug' => 'adidas-zx',
        'price' => 2500000,
        'image' => 'images/adidaszx.png',
        'description' => 'Sepatu Adidas Kekinian Ala Korean Street Stylish'
    ]);


    }
}
