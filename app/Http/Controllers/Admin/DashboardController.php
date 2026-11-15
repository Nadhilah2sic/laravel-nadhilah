<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending' => Booking::where('status', 'pending')->count(),
            'today' => Booking::whereDate('booking_date', today())->whereIn('status', ['approved', 'completed'])->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'owners' => User::where('role', 'owner')->count(),
            'doctors' => Doctor::active()->count(),
        ];

        $pending = Booking::with(['pet', 'doctor', 'owner'])
            ->where('status', 'pending')
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->take(8)
            ->get();

        $today = Booking::with(['pet', 'doctor', 'owner'])
            ->whereDate('booking_date', today())
            ->where('status', 'approved')
            ->orderBy('booking_time')
            ->get();

        return view('admin.dashboard', compact('stats', 'pending', 'today'));
    }
}
