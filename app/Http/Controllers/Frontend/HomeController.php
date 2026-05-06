<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination; // ضفنا الموديل ده هنا
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية (Home Page)
     * 
     */
   public function destinations()
{
    $destinations = \App\Models\Destination::all(); 
    // تأكد إن المسار هنا 'frontend.destinations' (لأن الملف جوه فولدر frontend)
    return view('frontend.destinations', compact('destinations'));
}
    public function index()
    {
        // 1. بنجيب أهم الوجهات عشان تظهر في قسم "Top Destinations" في الهوم
        // حطينا limit 6 عشان التصميم ما يبوظش
        $destinations = Destination::where('is_active', true)->latest()->take(6)->get();

        // 2. بنجيب الرحلات (لو حبيت تعرضها في الهوم برضه)
        $packages = Package::latest()->take(3)->get();
        
        // بنعرض صفحة الترحيب (تأكد إن ده اسم ملف الهوم عندك)
        return view('welcome', compact('destinations', 'packages'));
    }

    /**
     * عرض صفحة كل الرحلات (Packages Page)
     */
    public function trips()
    {
        $packages = Package::all();
        return view('frontend.trips', compact('packages'));
    }

    /**
     * عرض تفاصيل الوجهة (3D Details Page)
     */
    public function showDestination($id)
    {
        $destination = Destination::findOrFail($id);
        return view('frontend.destination_details', compact('destination'));
    }

    /**
     * عرض صفحة تفاصيل الباكدج
     */
  public function showPackage($id)
{
    $package = Package::findOrFail($id);
    $itinerary = is_string($package->itinerary) ? json_decode($package->itinerary, true) : $package->itinerary;

    // بنجيب الـ IDs اللي متخزنة في البرنامج
    $destIds = array_column($itinerary ?? [], 'destination_id');
    
    // بنجيب بيانات الوجهات دي كلها
    $destinationImages = \App\Models\Destination::whereIn('id', $destIds)->get();

    return view('frontend.packages.show', compact('package', 'itinerary', 'destinationImages'));
}
}