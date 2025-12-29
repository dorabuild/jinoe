<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Place::create([
            'name' => 'Lapangan Futsal Jinoe',
            'location' => 'Lhokseumawe',
            'description' => 'Lapangan standar internasional dengan rumput sintetis terbaik.',
            'price_per_hour' => 150000,
            'image' => 'futsal.jpg'
        ]);

        Place::create([
            'name' => 'Ruang Meeting VIP',
            'location' => 'Lhokseumawe',
            'description' => 'Ruangan tenang dengan fasilitas WiFi cepat dan proyektor.',
            'price_per_hour' => 75000,
            'image' => 'meeting.jpg'
        ]);
    } // Penutup function run
} // Penutup class PlaceSeeder
