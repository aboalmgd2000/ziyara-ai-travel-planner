<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guide;
use App\Models\Destination;
use App\Models\User; // لازم تضيف السطر ده فوق عشان نستخدم موديل اليوزر

class GuideController extends Controller
{
    public function index()
    {
        // ضفنا user في الـ with عشان الأدمن يشوف الحساب المربوط بالمرشد
        $guides = Guide::with(['destination', 'user'])->latest()->paginate(10);
        return view('admin.guides.index', compact('guides'));
    }

  public function create()
{
    $destinations = Destination::all();
    
    // التعديل هنا: ضفنا شرط إن الـ partner_type لازم يكون 'guide'
    $partnerUsers = User::where('role', 'partner')
                        ->where('partner_type', 'guide') // التأكد إنه مسجل كمرشد
                        ->whereDoesntHave('guide')      // والتأكد إن ملوش بروفايل لسه
                        ->get();

    return view('admin.guides.create', compact('destinations', 'partnerUsers'));
}

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id|unique:guides,user_id', // الربط الجديد
            'name'           => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'title'          => 'required|string|max:255',
            'daily_price'    => 'required|numeric',
            'rating'         => 'nullable|numeric|min:1|max:5',
            'bio'            => 'required|string',
            'languages'      => 'nullable|string',
            'avatar'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['avatar', 'languages']);

        if ($request->filled('languages')) {
            $data['languages'] = array_map('trim', explode(',', $request->languages));
        } else {
            $data['languages'] = [];
        }

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('guides', 'public');
        }

        $data['rating'] = $request->rating ?? 5.0;
        $data['reviews_count'] = 0;

        // الحفظ هيتم دلوقت بالـ user_id الجديد
        Guide::create($data);

        return redirect()->route('admin.guides.index')->with('success', 'Guide added successfully! 🎉');
    }

    public function edit(string $id)
    {
        $guide = Guide::findOrFail($id);
        $destinations = Destination::all();
        
        // بنجيب كل البارتنرز عشان لو حبيت تغير الربط في التعديل
        $partnerUsers = User::where('role', 'partner')->get();
        
        return view('admin.guides.edit', compact('guide', 'destinations', 'partnerUsers'));
    }

    public function update(Request $request, string $id)
    {
        $guide = Guide::findOrFail($id);

        $request->validate([
            'user_id'        => 'required|exists:users,id|unique:guides,user_id,' . $guide->id,
            'name'           => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'title'          => 'required|string|max:255',
            'daily_price'    => 'required|numeric',
            'rating'         => 'nullable|numeric|min:1|max:5',
            'bio'            => 'required|string',
            'languages'      => 'nullable|string',
            'avatar'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['avatar', 'languages']);

        if ($request->filled('languages')) {
            $data['languages'] = array_map('trim', explode(',', $request->languages));
        } else {
            $data['languages'] = [];
        }

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('guides', 'public');
        }

        $guide->update($data);

        return redirect()->route('admin.guides.index')->with('success', 'Guide updated successfully! 🎉');
    }

    public function destroy(string $id)
    {
        $guide = Guide::findOrFail($id);
        $guide->delete();
        return redirect()->route('admin.guides.index')->with('success', 'Guide deleted successfully!');
    }
}