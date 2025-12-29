<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaceController extends Controller
{
    public function index()
    {
        $places = Place::all();
        return view('places.index', compact('places'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('places.create', compact('categories'));
    }

    public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price_per_hour' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'location' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Tambahkan batas ukuran & format
    ]);

    // LOGIKA UPLOAD GAMBAR
    if ($request->hasFile('image')) {
        // Simpan gambar ke folder storage/app/public/places
        $imagePath = $request->file('image')->store('places', 'public');
        // Masukkan path gambar ke array data yang akan disimpan ke database
        $validatedData['image'] = $imagePath;
    }

    $validatedData['user_id'] = Auth::id();

    Place::create($validatedData);

    return redirect()->route('places.index')->with('success', 'Tempat berhasil ditambahkan!');
}

    public function show($id)
    {
        $place = Place::findOrFail($id);
        return view('places.show', compact('place'));
    }

    // Cukup Tulis Satu Kali Saja
    public function destroy($id)
    {
        $place = Place::findOrFail($id);
        $place->delete();

        return redirect()->route('places.index')->with('success', 'Tempat berhasil dihapus!');
    }
}
