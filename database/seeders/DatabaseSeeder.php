<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Place;     // <--- Wajib di-import
use App\Models\Category;  // <--- Wajib di-import
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT AKUN (Admin & User)
        User::create([
            'name' => 'Admin Jinoe',
            'email' => 'admin@jinoe.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Biasa',
            'email' => 'user@jinoe.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 2. BUAT KATEGORI
        // Pastikan Model Category sudah ada. Jika error, hapus bagian ini.
        $futsal = Category::create(['name' => 'Futsal']);
        $badminton = Category::create(['name' => 'Badminton']);
        $meeting = Category::create(['name' => 'Ruang Meeting']);

        // 3. BUAT DATA LAPANGAN (PLACES)
        Place::create([
            'name' => 'Lapangan Futsal Vinyl A',
            'description' => 'Lapangan dengan lantai vinyl standar internasional, nyaman dan tidak licin.',
            'price_per_hour' => 150000,
            'category_id' => $futsal->id,
            'location' => 'Lantai 1, Sayap Kiri',
            'image' => null, // Kita kosongkan dulu gambarnya
        ]);

        Place::create([
            'name' => 'Lapangan Futsal Rumput B',
            'description' => 'Lapangan rumput sintetis cocok untuk main santai.',
            'price_per_hour' => 120000,
            'category_id' => $futsal->id,
            'location' => 'Lantai 1, Sayap Kanan',
            'image' => null,
        ]);

        Place::create([
            'name' => 'Gor Badminton 1',
            'description' => 'Lapangan badminton karpet, pencahayaan terang.',
            'price_per_hour' => 80000,
            'category_id' => $badminton->id,
            'location' => 'Lantai 2',
            'image' => null,
        ]);

        Place::create([
            'name' => 'Ruang Meeting VIP',
            'description' => 'Kapasitas 10 orang, ada proyektor dan AC dingin.',
            'price_per_hour' => 200000,
            'category_id' => $meeting->id,
            'location' => 'Lantai 3',
            'image' => null,
        ]);

        $this->call(CategorySeeder::class);
    }
}
