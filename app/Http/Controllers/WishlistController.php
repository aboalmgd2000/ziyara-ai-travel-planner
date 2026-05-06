<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle(Request $request)
    {
        // 1. التأكد إن المستخدم مسجل دخول
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'id' => 'required|integer',
            'type' => 'required|string', 
        ]);

        $user = Auth::user();

        // 2. بندور هل الوجهة دي في المفضلة بتاعته ولا لأ
        $wishlist = $user->wishlists()
            ->where('wishlistable_id', $request->id)
            ->where('wishlistable_type', $request->type)
            ->first();

        // 3. لو موجودة نمسحها، لو مش موجودة نضيفها
        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed']);
        } else {
            $user->wishlists()->create([
                'wishlistable_id' => $request->id,
                'wishlistable_type' => $request->type,
            ]);
            return response()->json(['status' => 'added']);
        }
    }
    /**
     * عرض صفحة المفضلة للمستخدم الحالي
     */
    public function index()
    {
        // بنجيب المفضلة بتاعة اليوزر، وبنجيب معاها الداتا الأصلية (سواء وجهة أو باكدج)
        $wishlists = Auth::user()->wishlists()->with('wishlistable')->latest()->get();
        
        return view('frontend.wishlist', compact('wishlists'));
    }
}