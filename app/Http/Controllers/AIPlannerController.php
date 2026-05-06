<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Destination;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Guide;
use App\Models\Hotel;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\PartnerBookingNotification;

class AIPlannerController extends Controller
{
    public function viewHotel($id) {
        $hotel = Hotel::findOrFail($id);
        return view('frontend.hotel_details', compact('hotel'));
    }

    public function showForm()
    {
        $packages = Package::all(); 
        return view('frontend.trips', compact('packages'));
    }

    public function generatePlan(Request $request) {
        $apiKey = env('GROQ_API_KEY');
        $startDate = $request->input('start_date'); 
        
        // 1. جلب الوجهات مع التصنيف لضمان دقة أنواع السياحة
        $destinations = Destination::select('id', 'name', 'location', 'category')->get();
        $destListForAI = $destinations->map(fn($d) => 
            "ID: {$d->id} | Name: {$d->name} | Type: " . ($d->category ?? 'General')
        )->implode("\n");






        

        $url = "https://api.groq.com/openai/v1/chat/completions";

        // 2. الـ Prompt الجديد: مقسم لخدمة التصميم الـ Timeline
        $prompt = "You are a professional travel assistant for 'Ziyara' website.
            Design a detailed travel itinerary in Egypt ONLY using the provided Destination IDs.
            
            AVAILABLE DESTINATIONS:
            {$destListForAI}

            STRICT RULES:
            1. HYBRID TRIP: If multiple interests (e.g. Pharaonic + Beach) are selected, you MUST include destinations and activities for BOTH.
            2. NO TECHNICAL IDs: Do not mention (ID: X) in the activities text.
            3. DATES: START exactly on {$startDate}. Provide the date for each day.
            4. Return valid JSON only.

            USER INPUTS:
            - Interests: " . implode(' AND ', (array)$request->interest) . "
            - Duration: {$request->days} days
            - Budget: {$request->budget} USD

            OUTPUT STRUCTURE:
            {
              \"destination_id\": \"ID\",
              \"main_destination\": \"City Name\",
              \"title\": \"Trip Title\",
              \"description\": \"Marketing intro\",
              \"total_price\": \"{$request->budget}\",
              \"highlights\": [\"Point 1\", \"Point 2\"],
              \"itinerary\": [
                {
                  \"day\": 1,
                  \"title\": \"Day Theme\",
                  \"destination\": \"City Name\",
                  \"date\": \"Day Name, YYYY-MM-DD\",
                  \"activities\": [
                    {
                      \"time\": \"10:00 AM\",
                      \"activity\": \"Description\",
                      \"type\": \"transport OR monument OR nature OR culture OR adventure\"
                    }
                  ]
                }
              ]
            }";

        try {
            $response = Http::withOptions(['verify' => false, 'timeout' => 60])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'temperature' => 0.7, // رفع الحرارة للسماح بدمج أكثر من نوع سياحة
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $rawText = $data['choices'][0]['message']['content'];
                $cleanJson = preg_replace('/```json|```/', '', $rawText);
                $plan = json_decode(trim($cleanJson), true);

                $dbCity = Destination::find($plan['destination_id']);
                $plan['city_image'] = ($dbCity && $dbCity->image) 
                                      ? asset('storage/' . $dbCity->image) 
                                      : asset('frontend/assets/img/default-destination.jpg');

                return response()->json($plan);
            }

            return response()->json(['error' => 'Groq API Connection Failed'], 500);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkout(Request $request) {
        $bookingData = $request->only([
            'trip', 'dest', 'base_price', 'transfer_choice', 
            'guide_choice', 'hotel_tier', 'room_type', 'num_rooms', 'final_total', 'days'
        ]);

        if (empty($bookingData['trip'])) {
            return redirect()->route('home')->with('error', 'Please plan your trip first.');
        }

        return view('frontend.checkout', compact('bookingData'));
    }

    public function processCheckout(Request $request) {
        $destName = $request->input('destination'); 
        $destination = Destination::where('name', $destName)->first();
        $destId = $destination ? $destination->id : (Destination::first()->id ?? 1);
        $details = json_decode($request->input('details'), true);

        try {
            $booking = Booking::create([
                'user_id'        => auth()->id() ?? 1,
                'destination_id' => $destId, 
                'booking_date'   => now(),
                'guests_count'   => ($details['num_rooms'] ?? 1) * 2,
                'status'         => 'Pending', 
                'notes'          => "--- ZIYARA CUSTOM BOOKING ---\n" . 
                                    "Customer: {$request->first_name} {$request->last_name}\n" . 
                                    "Trip: {$request->trip_name} (" . ($details['days'] ?? 'N/A') . " Days)\n" . 
                                    "Total Paid: $" . $request->final_total
            ]);

            Stripe::setApiKey(env('STRIPE_SECRET'));
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'Ziyara Trip: ' . $request->trip_name],
                        'unit_amount' => (int) str_replace(',', '', $request->final_total) * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('stripe.success', ['booking_id' => $booking->id]),
                'cancel_url' => route('stripe.cancel', ['booking_id' => $booking->id]),
            ]);

            return redirect($session->url);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Checkout Error: ' . $e->getMessage());
        }
    }

    public function stripeSuccess(Request $request) {
    // 1. العثور على الحجز وتحديث حالته
    $booking = Booking::findOrFail($request->query('booking_id'));
    $booking->update(['status' => 'Confirmed']);

    // 2. إرسال الإيميل للبارتنر (هنا التركاية)
    try {
        // حط هنا إيميل الفندق أو المرشد أو شركة النقل
        $partnerEmail = 'partner@ziyara.com'; 
        Mail::to($partnerEmail)->send(new PartnerBookingNotification($booking));
    } catch (\Exception $e) {
        // لو حصل مشكلة في الإيميل، الموقع ميفصلش، بس سجل الخطأ في الـ Log
        \Log::error("Mail sending failed: " . $e->getMessage());
    }

    return redirect()->route('customer.dashboard')->with('success', 'Royal Trip Confirmed!');
}

    public function stripeCancel(Request $request) {
        return redirect()->route('home')->with('error', 'Payment Cancelled.');
    }

    public function customizeTrip(Request $request) {
        $tripName = $request->query('trip');
        $mainDest = $request->query('dest');
        $basePrice = $request->query('base_price', 0);
        $days = $request->query('days', 7);

        $destination = Destination::where('name', 'LIKE', "%{$mainDest}%")->first();
        $destId = $destination ? $destination->id : 1;

        $guides = Guide::where('destination_id', $destId)->get();
        $hotels = Hotel::where('destination_id', $destId)->orderBy('upgrade_price', 'asc')->get();

        return view('frontend.customize_trip', compact('tripName', 'mainDest', 'basePrice', 'days', 'guides', 'hotels'));
    }

    public function downloadTicket($id) {
        $booking = Booking::where('user_id', auth()->id())->where('status', 'Confirmed')->findOrFail($id);
        $cleanNote = preg_replace('/---.*?---/', '', $booking->notes);
        $tripTitle = str_replace(['Trip Title:', 'Selected City:', 'Customer:'], '', $cleanNote);
        $pdf = Pdf::loadView('frontend.customer.pdf-ticket', compact('booking', 'tripTitle'));
        return $pdf->download('Ziyara_Ticket_#' . $booking->id . '.pdf');
    }
    public function saveSession(Request $request) {
    // بنخزن الخطة الكاملة (الـ Object كله اللي راجع من الـ AI)
    session(['temp_full_plan' => $request->plan]); 
    session(['temp_start_date' => $request->start_date]);
    return response()->json(['status' => 'success']);
}

public function showItinerary() {
    $planData = session('temp_full_plan');
    $startDate = session('temp_start_date');

    if (!$planData) return redirect()->route('ai.form');

    // بنفك البيانات ونتأكد إنها مصفوفة
    $fullPlan = is_string($planData) ? json_decode($planData, true) : $planData;

    return view('frontend.ai_result', [
        'days' => $fullPlan, // هنا السر: بعتنا الـ Plan كاملة تحت اسم days
        'startDate' => $startDate
    ]);
}


}