<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // عرض صفحة البروفايل بالبيانات الحالية
    public function index()
    {
        $user = Auth::user();
        return view('frontend.profile', compact('user'));
    }

    // تحديث كافة الحقول اللي بعتها في الصورة
  public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|unique:users,email,' . $user->id,
        'phone'       => 'nullable|string|max:20',
        'address'     => 'nullable|string|max:255',
        'nationality' => 'nullable|string|max:100',
        'language'    => 'nullable|string|max:50',
        'avatar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user->name        = $request->name;
    $user->email       = $request->email;
    $user->phone       = $request->phone;
    $user->address     = $request->address;
    $user->nationality = $request->nationality;
    $user->language    = $request->language;

    if ($request->hasFile('avatar')) {
        if ($user->avatar) {
            Storage::delete('public/' . $user->avatar);
        }
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
    }

    $user->save();
    return back()->with('success', 'Profile updated successfully!');
}
}