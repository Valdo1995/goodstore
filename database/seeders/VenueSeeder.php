<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Venue;
class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Venue::create([
            'name' => 'Republic Padel',
            'slug' => 'republic-padel',
            'no_telp' =>  82180004887,
            'description' => 'Lapangan Padel yang memiliki 6 lapangan di Kota jakarta selatan',
            'address' => ' Jl. TB Simatupang, RT.11/RW.4, Tj. Bar., Kec. Jagakarsa, Kota Jakarta Selatan',
            'image' => 'images/republicpadel.jpeg'
        ]);

        Venue::create([
            'name' => 'Dome Padel',
            'slug' => 'dome-padel',
            'no_telp' => 85121325704,
            'description' => 'Temukan lapangan Dome Padel di Tebet, Jakarta! Arena indoor AC, nyaman dan luas untuk pengalaman bermain Padel yang tak terlupakan',
            'address' => 'Jl. Tebet Barat Dalam Raya No.65, RT.2/RW.5, Tebet Bar., Kec. Tebet, Kota Jakarta Selatan',
            'image' => 'images/domepadel.jpeg'
        ]);

        Venue::create([
            'name' => 'Social Padel House',
            'slug' => 'social-padel-house',
            'no_telp' =>  85210388815,
            'description' => 'Social Padel House is Jakarta’s premier lifestyle padel club, featuring international-standard courts',
            'address' => 'Jl. Denpasar Raya, RT.6/RW.7, Kuningan, Karet Kuningan, Kecamatan Setiabudi',
            'image' => 'images/socialpadelhouse.jpeg'
        ]);

        Venue::create([
            'name' => 'Court Yard Padel',
            'slug' => 'court-yard-padel',
            'no_telp' => 85210388815,
            'description' => 'Lapangan Padel yang memiliki 4 lapangan di Kota jakarta barat',
            'address' => 'Jl. Prisma Raya No.1, RT.1/RW.7, Kb. Jeruk, Kec. Kb. Jeruk, Kota Jakarta Barat',
            'image' => 'images/courtyardpadel.jpeg'
        ]);

        Venue::create([
            'name' => 'Air Padel',
            'slug' => 'air-padel',
            'no_telp' =>  82311178744,
            'description' => 'Air Padel Jakarta menawarkan pengalaman bermain padel dengan atmosfer premium. Terletak strategis di kawasan Antasari',
            'address' => 'Jl. Pangeran Antasari No.20, Cilandak Bar., Kec. Cilandak, Kota Jakarta Selatan',
            'image' => 'images/airpadel.jpeg'
        ]);

    }
}
