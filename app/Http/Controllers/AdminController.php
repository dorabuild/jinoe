<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking; // <--- Wajib ada biar kenal database Booking
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Cek Keamanan: Hanya Admin yang boleh masuk
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda bukan Admin!');
        }

        // Ambil data booking + data user pemesan + data lapangan
        $bookings = Booking::with(['user', 'place'])->latest()->get();

        return view('admin.dashboard', compact('bookings'));
    }

    public function updateStatus($id, $status)
    {
        $booking = Booking::findOrFail($id);

        // Hanya boleh status approved atau rejected
        if (in_array($status, ['approved', 'rejected'])) {
            $booking->status = $status;
            $booking->save();
            return redirect()->back()->with('success', 'Status berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Status tidak valid.');
    }
}
