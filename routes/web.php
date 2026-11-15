<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

// --- Publik ---------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal-dokter', [HomeController::class, 'schedule'])->name('schedule');

// --- Tamu (belum login) ---------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// --- Pemilik hewan --------------------------------------------------------
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data hewan
    Route::get('/hewan', [PetController::class, 'index'])->name('pets.index');
    Route::post('/hewan', [PetController::class, 'store'])->name('pets.store');
    Route::get('/hewan/{pet}/ubah', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/hewan/{pet}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/hewan/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    // Form booking (3 langkah)
    Route::get('/booking/baru', [BookingController::class, 'createPet'])->name('booking.create');
    Route::post('/booking/baru', [BookingController::class, 'storePet'])->name('booking.store-pet');
    Route::get('/booking/jadwal', [BookingController::class, 'schedule'])->name('booking.schedule');
    Route::post('/booking/jadwal', [BookingController::class, 'storeSchedule'])->name('booking.store-schedule');
    Route::get('/booking/konfirmasi', [BookingController::class, 'confirm'])->name('booking.confirm');
    Route::post('/booking/kirim', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/slot', [BookingController::class, 'slots'])->name('booking.slots');

    // Riwayat & detail
    Route::get('/riwayat', [BookingController::class, 'history'])->name('booking.history');
    Route::get('/booking/{booking}/berhasil', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{booking}/ubah', [BookingController::class, 'edit'])->name('booking.edit');
    Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Penilaian dokter
    Route::get('/booking/{booking}/nilai', [RatingController::class, 'create'])->name('rating.create');
    Route::post('/booking/{booking}/nilai', [RatingController::class, 'store'])->name('rating.store');
    Route::get('/booking/{booking}/terima-kasih', [RatingController::class, 'thanks'])->name('rating.thanks');
});

// --- Admin klinik ---------------------------------------------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/booking', [Admin\BookingController::class, 'index'])->name('bookings.index');
    // Rute statis harus sebelum rute {booking}
    Route::get('/booking/tambah', [Admin\BookingController::class, 'create'])->name('bookings.create');
    Route::get('/booking/slot', [Admin\BookingController::class, 'slots'])->name('bookings.slots');
    Route::post('/booking', [Admin\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::get('/booking/{booking}/ubah', [Admin\BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/booking/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/booking/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/booking/{booking}/setujui', [Admin\BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/booking/{booking}/tolak', [Admin\BookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/booking/{booking}/selesai', [Admin\BookingController::class, 'complete'])->name('bookings.complete');

    Route::resource('dokter', Admin\DoctorController::class)
        ->except('show')
        ->parameters(['dokter' => 'doctor'])
        ->names('doctors');
});
