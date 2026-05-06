<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTravelerController extends Controller
{
    public function index()
    {
        // بنجيب كل اليوزرز اللي مش أدمن
        $travelers = User::where('role', '!=', 'admin')->get(); 
        
        return view('admin.travelers.index', compact('travelers'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->back()->with('success', 'تم حذف المسافر بنجاح');
    }
}