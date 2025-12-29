<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Booking;
use App\Models\Category; // Tambahkan ini agar bisa memanggil model Category
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil data kategori untuk isi dropdown pencarian
        $categories = Category::all();

        // 2. Mulai Query untuk mengambil tempat
        $query = Place::with('category');

        // 3. LOGIKA PENCARIAN (Filter Nama)
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 4. LOGIKA FILTER (Filter Kategori)
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // 5. Eksekusi Query
        $places = $query->latest()->get();

        // 6. Kirim data ke view
        return view('home', compact('places', 'categories'));
    }

    public function show($id)
    {
        $place = Place::findOrFail($id);
        return view('detail', compact('place'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'place_id'   => 'required|exists:places,id',
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        // Pastikan user sudah login sebelum booking
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melakukan booking.');
        }

        Booking::create([
            'place_id'   => $request->place_id,
            'user_id'    => Auth::id(),
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'status'     => 'pending'
        ]);

        return redirect()->back()->with('success', 'Booking berhasil dibuat! Silakan tunggu konfirmasi.');
    }
}
