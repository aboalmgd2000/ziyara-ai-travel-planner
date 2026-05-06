<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\User;
use App\Models\Booking;

class DashboardController extends Controller
{
   public function index()
{
    // تجميع الإحصائيات الأساسية المضمونة
    $stats = [
        'destinations_count' => \App\Models\Destination::count(),
        'travelers_count'    => \App\Models\User::where('role', 'user')->count() ?: \App\Models\User::count(), 
        'bookings_count'     => \App\Models\Booking::count(),
        'pending_bookings'   => \App\Models\Booking::where('status', 'pending')->count(),
    ];

    // جلب آخر 5 حجوزات
    $latest_bookings = \App\Models\Booking::with(['user', 'destination'])
                        ->latest()
                        ->take(5)
                        ->get();

    return view('admin.dashboard', compact('stats', 'latest_bookings'));
}

public function travelers()
{
    // بنجيب كل المستخدمين اللي مش أدمن (أو كلهم حسب تصميمك)
    $travelers = User::where('role', '!=', 'admin')->get(); 
    
    // بنعرضهم في الصفحة اللي موجودة في views/admin/travelers/index.blade.php
    return view('admin.travelers.index', compact('travelers'));
}
public function destroyTraveler($id)
{
    $user = User::findOrFail($id);
    $user->delete();
    
    return back()->with('success', 'تم حذف المسافر بنجاح من نظام زيارة.');
}
}