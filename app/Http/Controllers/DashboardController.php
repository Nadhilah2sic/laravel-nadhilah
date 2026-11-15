<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'pets' => $user->pets()->count(),
            'active' => $user->bookings()->whereIn('status', ['pending', 'approved'])->count(),
            'done' => $user->bookings()->where('status', 'completed')->count(),
        ];

        // Kunjungan terdekat: booking aktif dengan tanggal >= hari ini
        $upcoming = $user->bookings()
            ->with(['pet', 'doctor'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first();

        $pets = $user->pets()->latest()->take(4)->get();

        return view('dashboard', compact('stats', 'upcoming', 'pets'));
    }
}
