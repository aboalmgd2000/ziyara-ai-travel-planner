<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class PartnerController extends Controller
{
   public function index() {
    $user = auth()->user();

    // 1. تشييك هل هو مرشد؟
    $guide = \App\Models\Guide::where('user_id', $user->id)->first();
    if ($guide) {
        $bookings = \App\Models\Booking::where('destination_id', $guide->destination_id)
                            ->with('user')
                            ->get();
        return view('frontend.partner.guide_dashboard', compact('bookings', 'guide'));
    }

    // 2. تشييك هل هو فندق؟
    $hotel = \App\Models\Hotel::where('user_id', $user->id)->first();
    if ($hotel) {
        // هنجيب الحجوزات اللي في مدينة الفندق ده
        $bookings = \App\Models\Booking::where('destination_id', $hotel->destination_id)
                            ->with('user')
                            ->get();
        return view('frontend.partner.hotel_dashboard', compact('bookings', 'hotel'));
    }

    return redirect('/')->with('error', 'Account not linked to any partner profile.');
}
}