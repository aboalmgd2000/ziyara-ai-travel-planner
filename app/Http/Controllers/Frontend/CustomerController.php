<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller; // مهم جداً عشان إحنا في فولدر فرعي
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CustomerController extends Controller
{
    public function index()
    {
        // سحب كل حجوزات السائح اللي مسجل دخول دلوقتي، من الأحدث للأقدم
        $bookings = Booking::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('frontend.customer.dashboard', compact('bookings'));
    }
    public function show($id)
{
    // هنجيب الحجز بشرط يكون بتاع اليوزر اللي فاتح بس عشان الأمان
    $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
    
    // تنظيف اسم الرحلة من الملاحظات
    $tripTitle = preg_replace('/---.*?---/', '', $booking->notes);
    $tripTitle = str_replace(['Trip Title:', 'Selected City:', 'Customer:'], '', $tripTitle);

    return view('frontend.customer.trip-details', compact('booking', 'tripTitle'));
}

public function createPaymentSession($id) {
    $booking = Booking::findOrFail($id);
    Stripe::setApiKey(env('STRIPE_SECRET'));

    $session = Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'usd',
                'product_data' => ['name' => 'Ziyara Trip Booking #' . $booking->id],
                'unit_amount' => $booking->total_price * 100, // السعر بالسنتات
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => route('payment.success', $booking->id),
        'cancel_url' => route('payment.cancel'),
    ]);

    return redirect($session->url);
}

public function paymentSuccess($id) {
    $booking = Booking::findOrFail($id);
    $booking->update(['status' => 'confirmed', 'payment_status' => 'paid']);
    return redirect()->route('customer.dashboard')->with('success', 'Payment Successful! Your trip is confirmed.');
}
}