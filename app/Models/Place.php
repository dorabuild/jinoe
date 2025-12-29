<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    // Mass Assignment - Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'description',
        'price_per_hour',
        'category_id',
        'location',
        'image',
        'user_id',
    ];

    // 1. RELASI KE KATEGORI (Ini yang menyebabkan error tadi)
    public function category()
    {
        // Artinya: Satu Place memiliki satu Category
        return $this->belongsTo(Category::class);
    }

    // 2. RELASI KE USER
    public function user()
    {
        // Artinya: Satu Place milik satu User (pemilik tempat)
        return $this->belongsTo(User::class);
    }
}
