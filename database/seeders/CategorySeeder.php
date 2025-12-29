<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // <--- PENTING: Baris ini wajib ada biar tidak error

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kita buat kategori otomatis di sini
        // Kamu bisa tambah atau ganti nama kategorinya sesuai kebutuhan

        Category::create([
            'name' => 'Olahraga',       // ID 1
        ]);

        Category::create([
            'name' => 'Hiburan',        // ID 2
        ]);

        Category::create([
            'name' => 'Ruang Rapat',    // ID 3
        ]);

        Category::create([
            'name' => 'Studio Foto',    // ID 4
        ]);
    }
}
