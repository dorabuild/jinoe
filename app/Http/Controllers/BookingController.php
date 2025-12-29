<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // 1. Menampilkan Form Booking
    public function create($id)
    {
        $place = Place::findOrFail($id); // Cari lapangan berdasarkan ID
        return view('bookings.create', compact('place'));
    }

    // 2. Menyimpan Data Booking ke Database
    public function store(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'date' => 'required|date|after_or_equal:today', // Tidak boleh tanggal lampau
            'start_time' => 'required',
            'duration' => 'required|integer|min:1|max:5', // Main minimal 1 jam
        ]);

        $place = Place::findOrFail($id);

        // Hitung jam selesai otomatis
        // Contoh: Main jam 10:00 + 2 jam = 12:00
        $startTime = $request->start_time;
        $endTime = date('H:i', strtotime($startTime) + ($request->duration * 3600));

        // Simpan ke Database
        Booking::create([
            'user_id' => Auth::id(),      // Siapa yang login
            'place_id' => $place->id,     // Lapangan mana
            'date' => $request->date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'pending',        // Status awal selalu pending
        ]);

        // Redirect ke Dashboard User dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Booking berhasil diajukan! Menunggu konfirmasi admin.');
    }
}
