<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination; // تأكد من استدعاء موديل الوجهات
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    // 1. عرض كل الباكدج
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    // 2. صفحة الإضافة
    public function create()
    {
        $destinations = Destination::all(); 
        return view('admin.packages.create', compact('destinations'));
    }

    // 3. حفظ الباكدج الجديدة
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'main_destination' => 'required|string',
            'category' => 'required',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'itinerary' => 'required|array',
        ]);

        $data = $request->all();

        // معالجة الـ Highlights والـ Itinerary كـ JSON
        $data['highlights'] = $request->has('highlights') ? json_encode($request->highlights) : json_encode([]); 
        $data['itinerary'] = json_encode($request->itinerary);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        Package::create($data);

        return redirect()->route('admin.packages.index')->with('success', 'تم حفظ الرحلة بنجاح!');
    }

    // 4. صفحة التعديل (تم إصلاح الخطأ هنا)
    public function edit(Package $package)
    {
        // لازم نجيب الوجهات هنا كمان عشان الـ Dropdown يشتغل
        $destinations = Destination::all(); 

        // فك الـ JSON لمصفوفة
        $package->itinerary = is_string($package->itinerary) ? json_decode($package->itinerary, true) : $package->itinerary;
        $package->highlights = is_string($package->highlights) ? json_decode($package->highlights, true) : $package->highlights;
        
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    // 5. تحديث الباكدج
    public function update(Request $request, Package $package)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'main_destination' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'itinerary' => 'required|array',
            'category' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($package->image) { Storage::disk('public')->delete($package->image); }
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        $data['itinerary'] = json_encode($request->itinerary);
        
        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success', 'Package updated successfully!');
    }

    // 6. الحذف
    public function destroy(Package $package)
    {
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->delete();
        return back()->with('success', 'Package deleted successfully!');
    }
}