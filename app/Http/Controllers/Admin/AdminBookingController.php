<?php

namespace App\Http\Controllers\Admin;
// ضيف السطر ده فوق خالص في الكنترولر
use App\Models\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index() {
    // بنجيب الحجوزات ومعاها بيانات اليوزر والوجهة (Eager Loading) عشان الموقع ميبقاش ثقيل
    $bookings = \App\Models\Booking::with(['user', 'destination'])->latest()->get();
    return view('admin.bookings.index', compact('bookings'));
}

public function updateStatus(Request $request, $id) {
    $booking = \App\Models\Booking::findOrFail($id);
    $booking->update(['status' => $request->status]);
    return redirect()->back()->with('success', 'تم تحديث حالة الحجز!');
}
public function show($id)
{
    // بنجيب الحجز مع بيانات الوجهة بتاعته
    $booking = Booking::with('destination')->findOrFail($id);
    return view('admin.bookings.show', compact('booking'));
}

public function destroy($id)
{
    // بنجيب الحجز وبنمسحه
    $booking = \App\Models\Booking::findOrFail($id);
    $booking->delete();

    // بنرجع لورا ومعانا رسالة نجاح
    return redirect()->back()->with('success', 'Booking deleted successfully!');
}
}
