<?php

use App\Http\Controllers\{
    ProfileController,
    HomeController,
    AdminController,
    BookingController,
    PlaceController
};
use App\Models\Booking;
use Illuminate\Support\Facades\{Route, Auth};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN PUBLIK (Tanpa Login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/place/{id}', [HomeController::class, 'show'])->name('place.show');

// --- AREA KHUSUS (Wajib Login & Verifikasi) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', function () {
        $user = Auth::user();
        // Jika admin, ambil semua data booking untuk ditampilkan di dashboard
        if (($user->role ?? 'user') === 'admin') {
            $bookings = Booking::with(['user', 'place'])->latest()->get();
            return view('dashboard', compact('bookings'));
        }
        return view('dashboard');
    })->name('dashboard');

    // Fitur Booking (User & Admin)
    Route::controller(BookingController::class)->group(function () {
        Route::get('/booking/{id}', 'create')->name('booking.create');
        Route::post('/booking/{id}', 'store')->name('booking.store');
    });

    // Fitur Places (Khusus Admin/Owner)
    // Resource ini mencakup: index, create, store, show, edit, update, destroy
    Route::resource('places', PlaceController::class);

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // --- AREA KHUSUS ADMIN (Tindakan Lanjutan) ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/booking/{id}/{status}', [AdminController::class, 'updateStatus'])->name('booking.update');
    });

});

require __DIR__.'/auth.php';
