<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\User; // استدعاء موديل اليوزر للربط

class HotelController extends Controller
{
    public function index()
    {
        // ضفنا user في الـ with عشان الأدمن يشوف مين مدير الفندق المربوط
        $hotels = Hotel::with(['destination', 'user'])->latest()->paginate(10);
        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
{
    $destinations = \App\Models\Destination::all();
    
    // هنجيب اليوزرز اللي نوعهم فندق ولسه مش مرتبطين بفندق فعلي
    $partnerUsers = \App\Models\User::where('role', 'partner')
                        ->where('partner_type', 'hotel') // الفلترة بالنوع اللي إنت عامله
                        ->whereDoesntHave('hotel')
                        ->get();

    return view('admin.hotels.create', compact('destinations', 'partnerUsers'));
}

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id|unique:hotels,user_id', // حقل الربط الجديد
            'name'           => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'stars'          => 'required|integer|min:1|max:5',
            'tier_name'      => 'required|string',
            'upgrade_price'  => 'required|numeric',
            'description'    => 'required|string',
            'features'       => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image', 'features']);

        if ($request->filled('features')) {
            $data['features'] = array_map('trim', explode(',', (string)$request->features));
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel added and linked to manager successfully! 🏨');
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $destinations = Destination::all();
        
        // جلب كل الشركاء لإتاحة تغيير المدير عند التعديل
        $partnerUsers = User::where('role', 'partner')->get();

        return view('admin.hotels.edit', compact('hotel', 'destinations', 'partnerUsers'));
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);
        
        $request->validate([
            'user_id'        => 'required|exists:users,id|unique:hotels,user_id,' . $hotel->id,
            'name'           => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'stars'          => 'required|integer|min:1|max:5',
            'tier_name'      => 'required|string',
            'upgrade_price'  => 'required|numeric',
            'description'    => 'required|string',
            'features'       => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image', 'features']);
        
        if ($request->filled('features')) {
            $data['features'] = array_map('trim', explode(',', (string)$request->features));
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel->update($data);
        return redirect()->route('admin.hotels.index')->with('success', 'Hotel updated successfully!');
    }

    public function destroy($id)
    {
        Hotel::findOrFail($id)->delete();
        return redirect()->route('admin.hotels.index')->with('success', 'Hotel deleted!');
    }
}